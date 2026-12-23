<?php
/**
 * Règles du plugin RP Auto vérifiées sur un vrai GLPI (base jetable de la CI, plugins RP et RP Auto installés et
 * activés).
 *
 *  - sélection des tickets : entité de la configuration et, si « Sous-entités » est coché, toutes ses sous-entités
 *    (petites-filles comprises) ; tickets résolus ou clos sur la période seulement ; ni corbeille, ni autre branche ;
 *  - envoi : un PDF par ticket, un ZIP rattaché à un document GLPI, et l'échec du mail (serveur SMTP fermé) remonté
 *    sans erreur PHP ;
 *  - pièces jointes : seules les images lisibles par FPDF sont placées, un ticket en échec ne bloque pas les autres ;
 *  - période : depuis la fin du dernier envoi réussi, pas depuis son début ;
 *  - action automatique : code de retour 1 ou 0 (sans valeur, GLPI 12 compte une erreur et arrête la tâche au 5e) ;
 *  - une seule configuration active par entité, refus sans erreur SQL ;
 *  - modèle de mail neutre, mise à jour prudente (ancien texte remplacé, texte modifié gardé) ;
 *  - suivis du ticket seulement, lien du ticket sans $_SERVER, textes, API dépréciées, lien vers la documentation.
 *
 * Usage : php test_regles.php <dossier GLPI>
 */

$glpi = rtrim($argv[1], '/');
chdir($glpi);
require "$glpi/vendor/autoload.php";
$kernel = new \Glpi\Kernel\Kernel();
$kernel->boot();

/** @var DBmysql $DB */
global $DB, $CFG_GLPI;

$failures = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$failures): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . ($ok || $detail === '' ? '' : " — $detail") . "\n";
    if (!$ok) {
        $failures++;
    }
};
$plugin = "$glpi/plugins/rpauto";
$logDir = GLPI_LOG_DIR;
$size = static fn(string $f): int => is_file("$logDir/$f") ? (int) filesize("$logDir/$f") : 0;
$tail = static fn(string $f, int $from): string => is_file("$logDir/$f") ? (string) substr((string) file_get_contents("$logDir/$f"), $from) : '';

// --- Données : A et B filles de la racine, A1 fille de A --------------------------------------------------------------
$entity = static function (string $name, int $parent, int $level) use ($DB): int {
    $DB->insert('glpi_entities', ['name' => $name, 'entities_id' => $parent, 'completename' => $name, 'level' => $level]);
    return (int) $DB->insertId();
};
$A  = $entity('CI A', 0, 2);
$A1 = $entity('CI A1', $A, 3);
$B  = $entity('CI B', 0, 2);

$ticket = static function (string $name, int $entity, string $solved, int $deleted = 0) use ($DB): int {
    $now = date('Y-m-d H:i:s');
    $DB->insert('glpi_tickets', [
        'name' => $name, 'content' => "<p>$name</p>", 'entities_id' => $entity, 'date' => $solved,
        'date_creation' => $now, 'date_mod' => $now, 'status' => 5, 'solvedate' => $solved,
        'is_deleted' => $deleted, 'users_id_recipient' => 2,
    ]);
    return (int) $DB->insertId();
};
$recent = date('Y-m-d H:i:s', strtotime('-3 days'));
$old    = date('Y-m-d H:i:s', strtotime('-3 months'));
$tA     = $ticket('Résolu récemment, entité A', $A, $recent);
$tAold  = $ticket('Résolu il y a 3 mois, entité A', $A, $old);
$tAdel  = $ticket('Dans la corbeille, entité A', $A, $recent, 1);
$tA1    = $ticket('Résolu récemment, sous-entité A1', $A1, $recent);
$tA1old = $ticket('Résolu il y a 3 mois, sous-entité A1', $A1, $old);
$tB     = $ticket('Résolu récemment, entité B', $B, $recent);

$tpl = (int) ($DB->request(['FROM' => 'glpi_notificationtemplates', 'WHERE' => ['name' => 'Rapport automatique PDF']])->current()['id'] ?? 0);
$check('installation : modèle de notification « Rapport automatique PDF »', $tpl > 0);

// --- Modèles de mails --------------------------------------------------------------------------------------------
$tags = ['report' => ['date.old', 'date.current']];
foreach (PluginRpautoSurvey::mailDefs() as $key => $def) {
    $check("mails : modèle « $key » à jour (neuf, ou ancien texte d'origine remplacé)", PluginRpautoMailtemplate::state($def) === 'current');
    $check("mails : modèle « $key » neutre", !preg_match('/<img|https?:/i', $def['subject'] . $def['html'] . $def['text']));
    foreach ($tags[$key] ?? [] as $tag) {
        $check("mails : modèle « $key », balise $tag", str_contains($def['html'], "##$tag##") && str_contains($def['text'], "##$tag##"));
    }
    // Un texte livré avant est remplacé sur place, un texte modifié est gardé ; le modèle est ensuite remis en état.
    $old = ['subject' => 'Ancien objet', 'html' => '<p>Ancien texte</p>', 'text' => 'Ancien texte'] + $def;
    PluginRpautoMailtemplate::write($old);
    PluginRpautoMailtemplate::upgrade([$def]);
    $check("mails : modèle « $key » modifié, gardé", PluginRpautoMailtemplate::state($def) === 'custom');
    PluginRpautoMailtemplate::upgrade([['previous' => [PluginRpautoMailtemplate::fingerprint($old['subject'], $old['html'])]] + $def]);
    $check("mails : modèle « $key » d'origine, remplacé", PluginRpautoMailtemplate::state($def) === 'current');
}

$DB->insert('glpi_plugin_rpauto_surveys', [
    'entities_id' => $A, 'gabarit' => $tpl, 'is_recursive' => 1, 'is_active' => 1, 'name' => 'CI',
    'tasks_private' => 0, 'tasks_img' => 1, 'suivis_private' => 0, 'suivis_img' => 1, 'ticket_desc' => 1, 'route_time' => 1,
]);
$sid = (int) $DB->insertId();
// Modèle supprimé dans GLPI : « Mettre à jour » le recrée et le choisit dans les configurations qui l'avaient.
(new NotificationTemplate())->delete(['id' => $tpl], true);
PluginRpautoSurvey::installTemplates();
$tpl = (int) (PluginRpautoSurvey::mailDefs()['report']['id'] ?? 0);
$check('mails : modèle supprimé, recréé à la mise à jour', $tpl > 0 && count(PluginRpautoSurvey::mailDefs()) === 1);
$check('mails : modèle recréé choisi dans la configuration', $tpl > 0 && (int) $DB->request(['FROM' => 'glpi_plugin_rpauto_surveys', 'WHERE' => ['id' => $sid]])->current()['gabarit'] === $tpl);

$DB->insert('glpi_plugin_rpauto_surveysuser', [
    'survey_id' => $sid, 'users_id' => 0, 'type' => 1, 'use_notification' => 0, 'alternative_email' => 'rapports@exemple.invalid',
]);

// Serveur SMTP fermé : aucun mail ne peut partir, l'échec doit être remonté proprement.
$CFG_GLPI['smtp_mode'] = MAIL_SMTP;
$CFG_GLPI['smtp_host'] = '127.0.0.1';
$CFG_GLPI['smtp_port'] = 1;
$CFG_GLPI['smtp_username'] = '';
$CFG_GLPI['smtp_check_certificate'] = 0;

$pdfDir = GLPI_PLUGIN_DOC_DIR . '/rp/rapports_auto';
$zipDir = GLPI_PLUGIN_DOC_DIR . '/rp/rapportsMass';
$run = static function () use ($pdfDir, $zipDir, $size, $tail): array {
    $pdfBefore = glob("$pdfDir/*.pdf") ?: [];
    $zipBefore = glob("$zipDir/*.zip") ?: [];
    $php = $size('php-errors.log');
    $mail = $size('mail-error.log');
    $ret = PluginRpautoReminder::cronRpautoMail(null);
    $pdfs = array_values(array_diff(glob("$pdfDir/*.pdf") ?: [], $pdfBefore));
    $zips = array_values(array_diff(glob("$zipDir/*.zip") ?: [], $zipBefore));
    $ids = array_map(static fn($f) => (int) preg_replace('/^.*_Ticket_(\d+)\.pdf$/', '$1', $f), $pdfs);
    sort($ids);
    $inZip = 0;
    foreach ($zips as $z) {
        $zip = new ZipArchive();
        if ($zip->open($z) === true) {
            $inZip += $zip->numFiles;
            $zip->close();
        }
    }
    // Deux passages dans la même seconde donneraient les mêmes noms de fichiers : on fait place nette.
    array_map('unlink', array_merge($pdfs, $zips));
    return ['ret' => $ret, 'ids' => $ids, 'zips' => count($zips), 'inZip' => $inZip,
        'php' => $tail('php-errors.log', $php), 'mail' => $tail('mail-error.log', $mail)];
};

// --- Pièces jointes du ticket A : une image PNG nommée .jpg, une WebP, un texte -------------------------------------
// FPDF ne lit que JPEG, PNG et GIF, et se fiait à l'extension : la PNG nommée .jpg et la WebP arrêtaient tout le passage.
$attach = static function (string $name, string $rel, string $bytes, string $mime) use ($DB, $tA, $A): void {
    $full = GLPI_DOC_DIR . '/' . $rel;
    is_dir(dirname($full)) || mkdir(dirname($full), 0777, true);
    file_put_contents($full, $bytes);
    $now = date('Y-m-d H:i:s');
    $DB->insert('glpi_documents', ['name' => $name, 'filename' => basename($rel), 'filepath' => $rel, 'mime' => $mime,
        'entities_id' => $A, 'sha1sum' => sha1($bytes), 'date_creation' => $now, 'date_mod' => $now]);
    $DB->insert('glpi_documents_items', ['documents_id' => (int) $DB->insertId(), 'items_id' => $tA, 'itemtype' => 'Ticket',
        'entities_id' => $A, 'date_creation' => $now, 'date_mod' => $now, 'date' => $now]);
};
$gd = imagecreatetruecolor(40, 20);
ob_start();
imagepng($gd);
$attach('Capture PNG nommée .jpg', 'JPG/ci/capture.jpg', (string) ob_get_clean(), 'image/jpeg');
if (function_exists('imagewebp')) {
    ob_start();
    imagewebp($gd);
    $attach('Image WebP', 'WEBP/ci/image.webp', (string) ob_get_clean(), 'image/webp');
}
$attach('Notes', 'TXT/ci/notes.txt', "notes\n", 'text/plain');
$rpautoLog = $size('rpauto.log');

// --- Sélection, sous-entités cochées ----------------------------------------------------------------------------------
$r = $run();
$check('pièces jointes : aucun rapport sauté (PNG nommée .jpg, WebP, texte)',
    !str_contains($tail('rpauto.log', $rpautoLog), 'non généré'), trim($tail('rpauto.log', $rpautoLog)));
$check('sélection (sous-entités) : A et A1 récents seulement', $r['ids'] === [$tA, $tA1],
    'obtenu ' . implode(',', $r['ids']) . ", attendu $tA,$tA1 (ancien A $tAold, corbeille $tAdel, ancien A1 $tA1old, B $tB)");
$check('envoi : un ZIP avec un PDF par ticket', $r['zips'] === 1 && $r['inZip'] === 2, "{$r['zips']} ZIP, {$r['inZip']} PDF");
$doc = $DB->request(['FROM' => 'glpi_documents', 'WHERE' => ['name' => ['LIKE', 'Rapport PDF : Export massif%']],
    'ORDER' => 'id DESC', 'LIMIT' => 1])->current() ?? [];
$check('envoi : le document GLPI pointe sur le ZIP',
    str_starts_with((string) ($doc['filepath'] ?? ''), '_plugins/rp/rapportsMass/RapportPDF_') && !empty($doc['sha1sum']),
    'filepath = ' . var_export($doc['filepath'] ?? null, true));
$check('envoi : échec du mail remonté (serveur fermé)', str_contains($r['mail'], '127.0.0.1:1'), trim($r['mail']));
$check('envoi : période inchangée quand le mail échoue',
    countElementsInTable('glpi_plugin_rpauto_send', ['survey_id' => $sid]) === 0);
$check('envoi : aucune erreur PHP', trim($r['php']) === '', substr(trim($r['php']), 0, 600));
$check('action automatique : code de retour 1 quand des rapports sont produits', $r['ret'] === 1, var_export($r['ret'], true));

// --- Sélection, entité seule ------------------------------------------------------------------------------------------
$DB->update('glpi_plugin_rpauto_surveys', ['is_recursive' => 0], ['id' => $sid]);
$r = $run();
$check('sélection (entité seule) : A récent seulement', $r['ids'] === [$tA], 'obtenu ' . implode(',', $r['ids']));
$check('sélection (entité seule) : aucune erreur PHP', trim($r['php']) === '', substr(trim($r['php']), 0, 600));

// --- Période : elle part de la fin du dernier envoi réussi ----------------------------------------------------------
$tAnew = $ticket('Résolu il y a une heure, entité A', $A, date('Y-m-d H:i:s', strtotime('-1 hour')));
$DB->insert('glpi_plugin_rpauto_send', [
    'survey_id' => $sid, 'send_from' => date('Y-m-d H:i:s', strtotime('-40 days')),
    'send_to' => date('Y-m-d H:i:s', strtotime('-2 days')), 'date_creation' => date('Y-m-d H:i:s', strtotime('-2 days')),
]);
$r = $run();
$check('période : seulement les tickets résolus depuis le dernier envoi', $r['ids'] === [$tAnew],
    'obtenu ' . implode(',', $r['ids']) . ", attendu $tAnew (déjà envoyé : $tA)");
$DB->delete('glpi_plugin_rpauto_send', ['survey_id' => $sid]);

// --- Rien à envoyer : code de retour 0 (sans valeur, GLPI 12 compterait une erreur) --------------------------------
$DB->update('glpi_plugin_rpauto_surveys', ['is_active' => 0], ['id' => $sid]);
$r = $run();
$check('action automatique : code de retour 0 sans rapport', $r['ret'] === 0 && $r['ids'] === [], var_export($r['ret'], true));

// --- Une seule configuration active par entité ------------------------------------------------------------------------
$DB->update('glpi_plugin_rpauto_surveys', ['is_active' => 1], ['id' => $sid]);
$sql = $size('sql-errors.log');
$dup = (new PluginRpautoSurvey())->add(['name' => 'CI doublon', 'entities_id' => $A, 'is_active' => 1, 'gabarit' => $tpl]);
$check('configuration : deuxième configuration active refusée', $dup === false);
$form = (string) file_get_contents("$plugin/front/survey.form.php");
$check('configuration : adresse enregistrée seulement si la configuration est créée',
    (bool) preg_match('/\$id = \$survey->add\(\$_POST\);\s*(\/\/[^\n]*\n\s*)?if \(\$id\) \{/', $form));
$check('configuration : aucune erreur SQL', $size('sql-errors.log') === $sql);

// --- Textes, API dépréciées, désinstallation, lien ------------------------------------------------------------------
$code = '';
foreach (array_merge(glob("$plugin/*.php"), glob("$plugin/inc/*.php"), glob("$plugin/front/*.php")) as $file) {
    $code .= file_get_contents($file);
}
foreach (["'Rpauto survey'", 'Affichager', 'déscription', "'Model de notification'", "tâches privés'", '"Rp Auto"',
          "Activé d'abord", 'only one survey is allowed', "'Rpauto Mail'"] as $typo) {
    $check('textes : plus de « ' . trim($typo, "'\"") . ' »', !str_contains($code, $typo));
}
foreach (['/(?<![\w>:])utf8_decode\(/' => 'utf8_decode()', '/Sanitizer::/' => 'Sanitizer', '/->ErrorInfo\b/' => '$mailer->ErrorInfo',
          '/->(Subject|Body|AltBody)\s*=/' => '$mailer->Subject/Body/AltBody', '/->(ClearAddresses|addCustomHeader)\(/' => 'méthodes PHPMailer',
          '/new \\\\QueryExpression\(/' => '\QueryExpression', '/displayRightError\(/' => 'Html::displayRightError()'] as $rx => $label) {
    $check("API : plus de $label", !preg_match($rx, $code));
}
$reminder = (string) file_get_contents("$plugin/inc/reminder.class.php");
$check('suivis : seulement ceux du ticket (pas ceux d\'un problème ou d\'un changement de même numéro)',
    substr_count($reminder, "glpi_itilfollowups.itemtype = 'Ticket'") === 2
    && !str_contains($reminder, 'glpi_users.id WHERE items_id = $ticketid'));
$check('PDF : lien du ticket sans $_SERVER (absent quand le cron du serveur lance l\'envoi)',
    !str_contains($reminder, "\$_SERVER['HTTP_REFERER']"));
$check('désinstallation : l\'action automatique n\'est plus réenregistrée',
    substr_count((string) file_get_contents("$plugin/hook.php"), 'CronTask::Register(') === 1);
$check('setup : lien vers la documentation',
    str_contains((string) file_get_contents("$plugin/setup.php"), "'homepage'       => 'https://jcd-glpi-plugins.github.io/rpauto/'"));

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
