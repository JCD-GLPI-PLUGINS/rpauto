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


include('../../../inc/includes.php');

// Carte « Modèles de mails » : reprendre le texte du plugin.
if (isset($_POST['mailtemplate_restore'])) {
   Session::checkRight('plugin_rpauto', UPDATE);
   PluginRpautoMailtemplate::handlePost(PluginRpautoSurvey::mailDefs());
   Html::back();
}

Html::header(PluginRpautoSurvey::getTypeName(2), '', "admin", "pluginrpautomenu");

$rpauto = new PluginRpautoSurvey();
$rpauto->checkGlobal(READ);

if ($rpauto->canView()) {
   // Avant la liste : celle-ci occupe toute la hauteur de l'écran, la carte ne se verrait pas dessous.
   if (Session::haveRight('plugin_rpauto', UPDATE)) {
      echo PluginRpautoMailtemplate::card(PluginRpautoSurvey::mailDefs(), PLUGIN_RPAUTO_WEBDIR . '/front/survey.php');
   }

   Search::show('PluginRpautoSurvey');

} else {
   throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

Html::footer();
