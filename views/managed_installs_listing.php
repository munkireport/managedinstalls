<?php 

$this->view('listings/default',
[
  "i18n_title" => 'managedinstalls.title',
  "js_link" => "module/managedinstalls/js/managedinstalls_functions",
  "js_init" => "initializeManagedInstalls('$name', '$version')",
  "table" => [
    [
      "column" => "machine.computer_name",
      "i18n_header" => "listing.computername",
      "formatter" => "clientDetail",
      "tab_link" => "munki",
    ],
    [
      "column" => "reportdata.serial_number",
      "i18n_header" => "displays_info.machineserial",
      "filter" => "managedInstallsFilter",
    ],
    ["column" => "managedinstalls.name", "i18n_header" => "name",],
    [
      "column" => "managedinstalls.display_name",
      "i18n_header" => "displayname",
      "formatter" => "managedInstallAppIcon",
    ],
    ["column" => "managedinstalls.version", "i18n_header" => "version",],
    [
      "column" => "managedinstalls.status",
      "i18n_header" => "status",
      "formatter" => "managedInstallStatus"
    ],
    [
      "column" => "managedinstalls.munki_timestamp",
      "i18n_header" => "managedinstalls.timestamp",
      "formatter" => "timestampToMoment",
    ],
    [
      "column" => "managedinstalls.size",
      "i18n_header" => "size",
      "formatter" => "fileSize"
    ],
    ["column" => "managedinstalls.type", "i18n_header" => "type",],
    [
      "column" => "managedinstalls.optional_install",
      "i18n_header" => "managedinstalls.optional_install",
      "formatter" => "format_managedinstalls_yes_no",
    ],
    [
      "column" => "managedinstalls.developer",
      "i18n_header" => "managedinstalls.developer"
    ],
    [
      "column" => "reportdata.timestamp",
      "i18n_header" => "listing.checkin",
      "formatter" => "timestampToMoment",
    ],
  ]
]);
