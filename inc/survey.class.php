<?php
/*
 * @version $Id: HEADER 15930 2011-10-30 15:47:55Z tsmr $
 -------------------------------------------------------------------------
 rpauto plugin for GLPI
 Copyright (C) 2016-2022 by the rpauto Development Team.

 https://github.com/pluginsglpi/rpauto
 -------------------------------------------------------------------------

 LICENSE

 This file is part of rpauto.

 rpauto is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 (at your option) any later version.

 rpauto is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU General Public License for more details.

 You should have received a copy of the GNU General Public License
 along with rpauto. If not, see <http://www.gnu.org/licenses/>.
 --------------------------------------------------------------------------
 */


if (!defined('GLPI_ROOT')) {
   die("Sorry. You can't access this file directly");
}

/**
 * Class PluginRpautoSurvey
 */
class PluginRpautoSurvey extends CommonDBTM {

   static $rightname = "plugin_rpauto";
  /* public $dohistory = true;

   public $can_be_translated = true;*/

   static function getTypeName($nb = 0) {
      return _n('Rapport automatique', 'Rapports automatiques', $nb, 'rpauto');
   }

   const TPL_NAME    = 'Rapport automatique PDF';
   const TPL_COMMENT = 'Created by the plugin RPAUTO';

   /**
    * Texte du mail tel que le plugin le crée ; il se modifie ensuite dans Configuration → Notifications → Modèles de
    * notifications. 'previous' : empreintes des textes livrés avant.
    */
   static function mailTemplate(): array {
      $html = PluginRpautoMailtemplate::frame(
         "Rapports d'intervention",
         PluginRpautoMailtemplate::p('Bonjour,')
         . PluginRpautoMailtemplate::p("Voici vos rapports d'intervention de la période, dans le fichier ZIP joint.")
         . PluginRpautoMailtemplate::rows([['Période', '##date.old## au ##date.current##']])
         . PluginRpautoMailtemplate::p('Cordialement,')
      );
      return [
         'subject'  => "[GLPI] | Rapports d'intervention du ##date.old## au ##date.current##",
         'html'     => $html,
         'text'     => PluginRpautoMailtemplate::text($html),
         'previous' => ['58666fa8ab97192ee54c2435ea60b97a85e6c663'],
      ];
   }

   /**
    * Les modèles de mails du plugin présents dans GLPI : ceux qui portent son nom, et ceux choisis dans une
    * configuration (un modèle renommé reste reconnu).
    */
   static function mailDefs(): array {
      global $DB;

      $used = [];
      foreach ($DB->request(['SELECT' => ['gabarit'], 'FROM' => 'glpi_plugin_rpauto_surveys']) as $row) {
         $used[(int)$row['gabarit']] = true;
      }
      $defs = [];
      foreach ((new NotificationTemplate())->find(['comment' => self::TPL_COMMENT], ['id ASC']) as $row) {
         $id = (int)$row['id'];
         if ($row['name'] === self::TPL_NAME || isset($used[$id])) {
            $defs[$defs === [] ? 'report' : 'report_' . $id] = [
               'id'    => $id,
               'label' => $row['name'] . ($defs === [] ? '' : " (n° $id)"),
            ] + self::mailTemplate();
         }
      }
      return $defs;
   }

   /**
    * Installation et mise à jour : crée le modèle s'il manque (et le choisit dans les configurations dont le modèle
    * n'existe plus), puis donne le texte actuel aux modèles jamais modifiés.
    */
   static function installTemplates(): void {
      global $DB;

      $defs = self::mailDefs();
      if ($defs === []) {
         $id = PluginRpautoMailtemplate::create(self::TPL_NAME, 'Ticket', self::TPL_COMMENT, self::mailTemplate());
         if ($id > 0) {
            foreach ($DB->request(['SELECT' => ['id', 'gabarit'], 'FROM' => 'glpi_plugin_rpauto_surveys']) as $row) {
               if (!(new NotificationTemplate())->getFromDB((int)$row['gabarit'])) {
                  $DB->update('glpi_plugin_rpauto_surveys', ['gabarit' => $id], ['id' => $row['id']]);
               }
            }
         }
      }
      PluginRpautoMailtemplate::upgrade($defs);
   }


   function defineTabs($options = []) {

      $ong = [];
      $this->addDefaultFormTab($ong);
      $this->addStandardTab(Log::class, $ong, $options);
      return $ong;
   }

   /*function canCreateItem() {

      if (!$this->checkEntity()) {
         return false;
      }
      return true;
   }*/

   /**
    * @return array
    */
   function rawSearchOptions() {

      $tab = [];

      $tab[] = [
         'id'                 => 'common',
         'name'               => self::getTypeName(2)
      ];

      $tab[] = [
         'id'                 => '1',
         'table'              => $this->getTable(),
         'field'              => 'name',
         'name'               => __('Name'),
         'datatype'           => 'itemlink',
         'itemlink_type'      => $this->getType(),
         'massiveaction'      => false
      ];

      $tab[] = [
         'id'                 => '2',
         'table'              => $this->getTable(),
         'field'              => 'is_active',
         'name'               => __('Active'),
         'datatype'           => 'bool'
      ];

      $tab[] = [
         'id'                 => '3',
         'table'              => $this->getTable(),
         'field'              => 'comment',
         'name'               => __('Comments'),
         'datatype'           => 'text'
      ];

      $tab[] = [
         'id'                 => '4',
         'table'              => $this->getTable(),
         'field'              => 'date_mod',
         'name'               => __('Last update'),
         'massiveaction'      => false,
         'datatype'           => 'datetime'
      ];

      $tab[] = [
         'id'                 => '5',
         'table'              => $this->getTable(),
         'field'              => 'date_creation',
         'name'               => __('Creation date'),
         'datatype'           => 'date'
      ];

      $tab[] = [
         'id'                 => '6',
         'table'              => 'glpi_entities',
         'field'              => 'completename',
         'name'               => __('Entity'),
         'datatype'           => 'dropdown'
      ];

      $tab[] = [
         'id'                 => '11',
         'table'              => $this->getTable(),
         'field'              => 'is_recursive',
         'name'               => __('Child entities'),
         'datatype'           => 'bool'
      ];

      return $tab;
   }


   /**
    * Print survey
    *
    * @param       $ID
    * @param array $options
    *
    * @return bool
    */
   function showForm($ID, $options = []) {
      global $DB;
      
      if (!$this->canView()) {
         return false;
      }

      $this->initForm($ID, $options);
      $this->showFormHeader($options);

      echo "<tr class='tab_bg_1'>";
      /*echo "<td>" . __('Name') . "</td>";
      echo "<td>";
      echo Html::input('name', ['value' => $this->fields['name'], 'size' => 40, ]);
      echo "</td>";*/

      echo "<td>" . __('Name') . "<span class='required'>*</span></td>";
      echo "<td>";
      echo '<input type="text" name="name" required="" size="40" placeholder="Nom" value="'.htmlspecialchars((string)$this->fields['name'], ENT_QUOTES, 'UTF-8').'">';
      echo "</td>";  

      echo "<td>" . __('Comments') . "</td>";
      echo "<td>";
      echo Html::textarea([
                             'name'    => 'comment',
                             'value'    => $this->fields["comment"],
                             'cols'    => '60',
                             'rows'    => '6',
                             'display' => false,
                          ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Entity') . "</td>";
      echo "<td>";
      Dropdown::show('Entity', [
         'name' => 'entities_id',
         'value' => $this->fields["entities_id"],
         'display_emptychoice' => 1,
         'specific_tags' => [],
         'itemtype' => 'Entity',
         'displaywith' => [],
         'emptylabel' => "-----",
         'used' => [],
         'toadd' => [],
         'entity_restrict' => 0,
      ]); 
      echo "</td><td colspan='2'></td></tr>";


      $ID_notificationtemplates = $DB->doQuery("SELECT id FROM glpi_notificationtemplates WHERE NAME = 'Rapport automatique PDF'")->fetch_object();
      if(empty($this->fields["gabarit"])){
         $this->fields["gabarit"] = $ID_notificationtemplates->id ?? 0;
      }
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Modèle de notification', 'rpauto') . "</td>";
      echo "<td>";
      //notificationtemplates_id
      Dropdown::show('NotificationTemplate', [
         'name' => 'gabarit',
         'value' => $this->fields["gabarit"],
         'display_emptychoice' => 1,
         'specific_tags' => [],
         'itemtype' => 'NotificationTemplate',
         'displaywith' => [],
         'emptylabel' => "-----",
         'used' => [],
         'toadd' => [],
         'entity_restrict' => 0,
      ]); 
      echo "</td><td colspan='2'></td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Active') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("is_active", $this->fields["is_active"]);
      echo "</td><td colspan='2'></td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Affichage des tâches privées', 'rpauto') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("tasks_private", $this->fields["tasks_private"]);
      echo "</td>";
      echo "<td>" . __('Affichage des images des tâches', 'rpauto') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("tasks_img", $this->fields["tasks_img"]);
      echo "</td>";
      echo "<td colspan='2'></td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Affichage des suivis privés', 'rpauto') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("suivis_private", $this->fields["suivis_private"]);
      echo "</td>";
      echo "<td>" . __('Affichage des images des suivis', 'rpauto') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("suivis_img", $this->fields["suivis_img"]);
      echo "</td>";
      echo "<td colspan='2'></td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Affichage de la description du ticket', 'rpauto') . "</td>";
      echo "<td>";
      Dropdown::showYesNo("ticket_desc", $this->fields["ticket_desc"]);
      echo "</td>";
      if (Plugin::isPluginActive('rt')) {
         echo "<td>" . __('Affichage du temps de trajet', 'rpauto') . "</td>";
         echo "<td>";
         Dropdown::showYesNo("route_time", $this->fields["route_time"]);
         echo "</td>";
      }
      echo "<td colspan='2'></td></tr>";

      /*echo "<td>" . __('Email') . "</td>";
      echo "<td>";
      $mail = $DB->doQuery("SELECT alternative_email FROM glpi_plugin_rpauto_surveysuser WHERE survey_id = $ID")->fetch_object();
      if(empty($mail->alternative_email)){$mail = '';}else{$mail = $mail->alternative_email;}
      echo Html::input('mail', ['value' => $mail, 'size' => 40,'required']);
      echo "</td>"; */ 

      echo "<td>" . __('Email') . "<span class='required'>*</span></td>";
      echo "<td>";
      $mail = $DB->doQuery("SELECT alternative_email FROM glpi_plugin_rpauto_surveysuser WHERE survey_id = $ID")->fetch_object();
      if(empty($mail->alternative_email)){$mail = '';}else{$mail = $mail->alternative_email;}
      echo '<input type="mail" name="mail" required="" size="40" placeholder="email" value="'.htmlspecialchars((string)$mail, ENT_QUOTES, 'UTF-8').'">';
      echo "</td>";  

      echo Html::hidden('plugin_rpauto_survey_csrf_token', ['value' => Session::getNewCSRFToken(true)]);

      $this->showFormButtons($options);

      return true;
   }

   /**
    * Prepare input datas for adding the item
    **/
   function prepareInputForAdd($input) {

      if ($input['is_active'] == 1) {
         $dbu = new DbUtils();
         //we must store only one survey by entity
         $condition  = ['is_active' => 1]
                        + $dbu->getEntitiesRestrictCriteria($this->getTable(), 'entities_id', $input['entities_id'], true);
         $found = $this->find($condition);
         if (count($found) > 0) {
            Session::addMessageAfterRedirect(__('Erreur : une seule configuration de rapports automatiques par entité', 'rpauto'), false, ERROR);
            return false;
         }
      }

      return $input;
   }

   /**
    * Prepare input datas for updating the item
    **/
   function prepareInputForUpdate($input){
      global $DB;

      $id = (int)($input['id'] ?? 0);
      $mail = (string)($input['mail'] ?? '');
      if ($id > 0) {
         $DB->update('glpi_plugin_rpauto_surveysuser', [
            'alternative_email' => $mail
         ], [
            'survey_id' => $id
         ]);
      }

      //active external survey for entity
      if ($input['is_active'] == 1) {
         $dbu = new DbUtils();
         //we must store only one survey by entity (other this one)
         $condition  = ['is_active' => 1,
                        ['NOT' => ['id' => $this->getID()]]]
                       + $dbu->getEntitiesRestrictCriteria($this->getTable(), 'entities_id', $input['entities_id'], true);
         $found = $this->find($condition);
         if (count($found) > 0) {
            Session::addMessageAfterRedirect(__('Erreur : une seule configuration de rapports automatiques par entité',
                                                'rpauto'), false, ERROR);
            return false;
         }
      }

      return $input;
   }
}
