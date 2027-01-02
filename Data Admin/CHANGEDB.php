<?php
//USE ;end TO SEPERATE SQL STATEMENTS. DON'T USE ;end IN ANY OTHER PLACES!

$sql=array() ;
$count=0 ;

//v0.0.00
$sql[$count][0]="0.0.00" ;
$sql[$count][1]="-- First version, nothing to update" ;


//v1.0.00
$count++;
$sql[$count][0]="1.0.00" ;
$sql[$count][1]="" ;

//v1.1.00
$count++;
$sql[$count][0]="1.1.00" ;
$sql[$count][1]="
INSERT INTO `gibbonAction` (`gibbonModuleID`, `name`, `precedence`, `category`, `description`, `URLList`, `entryURL`, `entrySidebar`, `menuShow`, `defaultPermissionAdmin`, `defaultPermissionTeacher`, `defaultPermissionStudent`, `defaultPermissionParent`, `defaultPermissionSupport`, `categoryPermissionStaff`, `categoryPermissionStudent`, `categoryPermissionParent`, `categoryPermissionOther`) VALUES ((SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin'), 'Manage Records', '0', 'Actions', 'Allows users to view database table information.', 'records_manage.php,records_orphaned.php,records_duplicates.php', 'records_manage.php', 'Y', 'Y', 'Y', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N');end
INSERT INTO `gibbonPermission` (`permissionID` ,`gibbonRoleID` ,`gibbonActionID`) VALUES (NULL , '1', (SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Manage Records'));end
INSERT INTO `gibbonAction` (`gibbonModuleID`, `name`, `precedence`, `category`, `description`, `URLList`, `entryURL`, `entrySidebar`, `menuShow`, `defaultPermissionAdmin`, `defaultPermissionTeacher`, `defaultPermissionStudent`, `defaultPermissionParent`, `defaultPermissionSupport`, `categoryPermissionStaff`, `categoryPermissionStudent`, `categoryPermissionParent`, `categoryPermissionOther`) VALUES ((SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin'), 'Data Admin Settings', '0', 'Settings', 'Allows adminitrators to configure import settings.', 'settings.php,settingsProcess.php', 'settings.php', 'Y', 'Y', 'Y', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N');end
INSERT INTO `gibbonPermission` (`permissionID` ,`gibbonRoleID` ,`gibbonActionID`) VALUES (NULL , '1', (SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Data Admin Settings'));end
INSERT INTO `gibbonSetting` (`scope` ,`name` ,`nameDisplay` ,`description` ,`value`)VALUES ('Data Admin', 'enableUserLevelPermissions', 'Enable User-level Permissions', 'Restrict user imports and exports based on their role. Otherwise only the Import & Export permission is checked.', 'Y');end
INSERT INTO `gibbonSetting` (`scope` ,`name` ,`nameDisplay` ,`description` ,`value`)VALUES ('Data Admin', 'importCustomFolderLocation', 'Custom Imports Folder', 'Path to custom import types folder, relative to uploads.', '/imports');end
INSERT INTO `gibbonSetting` (`scope` ,`name` ,`nameDisplay` ,`description` ,`value`)VALUES ('Data Admin', 'exportSnapshotsFolderLocation', 'Snapshots Folder', 'Path to database snapshots folder, relative to uploads.', '/snapshots');end
INSERT INTO `gibbonSetting` (`scope` ,`name` ,`nameDisplay` ,`description` ,`value`)VALUES ('Data Admin', 'exportDefaultFileType', 'Default Export File Type', '', 'Excel2007');end
" ;

//v1.2.00
$count++;
$sql[$count][0]="1.2.00" ;
$sql[$count][1]="";

//v1.2.01
$count++;
$sql[$count][0]="1.2.01" ;
$sql[$count][1]="
UPDATE `gibbonAction` SET `name`='Import From File', `category`='Data Import' WHERE name='Import & Export' AND gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin');end
UPDATE `gibbonAction` SET `category`='Data Import' WHERE name='View Import History' AND gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin');end
UPDATE `gibbonAction` SET `category`='Database' WHERE name='Manage Records' AND gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin');end
UPDATE `gibbonAction` SET `category`='Database' WHERE name='Manage Snapshots' AND gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin');end
";

//v1.2.02
$count++;
$sql[$count][0]="1.2.02" ;
$sql[$count][1]="
INSERT INTO `gibbonAction` (`gibbonModuleID`, `name`, `precedence`, `category`, `description`, `URLList`, `entryURL`, `defaultPermissionAdmin`, `defaultPermissionTeacher`, `defaultPermissionStudent`, `defaultPermissionParent`, `defaultPermissionSupport`, `categoryPermissionStaff`, `categoryPermissionStudent`, `categoryPermissionParent`, `categoryPermissionOther`) VALUES ((SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin'), 'Combine Similar Fields', 0, 'Data Tools', '', 'duplication_combine.php,duplication_combineConfirm.php', 'duplication_combine.php', 'Y', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N') ;end
INSERT INTO `gibbonPermission` (`permissionID` ,`gibbonRoleID` ,`gibbonActionID`) VALUES (NULL , '1', (SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Combine Similar Fields'));end
";

//v1.2.03
$count++;
$sql[$count][0]="1.2.03" ;
$sql[$count][1]="";

//v1.3.00
$count++;
$sql[$count][0]="1.3.00" ;
$sql[$count][1]="";

//v1.3.01
$count++;
$sql[$count][0]="1.3.01" ;
$sql[$count][1]="";

//v1.3.02
$count++;
$sql[$count][0]="1.3.02" ;
$sql[$count][1]="";

//v1.3.03
$count++;
$sql[$count][0]="1.3.03" ;
$sql[$count][1]="";

//v1.3.04
$count++;
$sql[$count][0]="1.3.04" ;
$sql[$count][1]="";

//v1.3.05
$count++;
$sql[$count][0]="1.3.05" ;
$sql[$count][1]="
INSERT INTO `gibbonAction` (`gibbonModuleID`, `name`, `precedence`, `category`, `description`, `URLList`, `entryURL`, `defaultPermissionAdmin`, `defaultPermissionTeacher`, `defaultPermissionStudent`, `defaultPermissionParent`, `defaultPermissionSupport`, `categoryPermissionStaff`, `categoryPermissionStudent`, `categoryPermissionParent`, `categoryPermissionOther`) VALUES ((SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin'), 'Find Usernames', 0, 'Data Tools', '', 'tools_findUsernames.php', 'tools_findUsernames.php', 'Y', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N') ;end
INSERT INTO `gibbonPermission` (`permissionID` ,`gibbonRoleID` ,`gibbonActionID`) VALUES (NULL , '1', (SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Find Usernames'));end
";

//v1.3.06
$count++;
$sql[$count][0]="1.3.06" ;
$sql[$count][1]="";

//v1.3.07
$count++;
$sql[$count][0]="1.3.07" ;
$sql[$count][1]="";

//v1.4.00
$count++;
$sql[$count][0]="1.4.00" ;
$sql[$count][1]="";

//v1.4.01
$count++;
$sql[$count][0]="1.4.01" ;
$sql[$count][1]="";

//v1.4.02
$count++;
$sql[$count][0]="1.4.02" ;
$sql[$count][1]="";


//v1.5.00
$count++;
$sql[$count][0]="1.5.00" ;
$sql[$count][1]="
DELETE FROM `gibbonPermission` WHERE gibbonPermission.gibbonActionID=(SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Import From File');end
DELETE FROM `gibbonPermission` WHERE gibbonPermission.gibbonActionID=(SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='View Import History');end
DELETE FROM `gibbonAction` WHERE gibbonAction.gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin') AND gibbonAction.name='Import From File';end
DELETE FROM `gibbonAction` WHERE gibbonAction.gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin') AND gibbonAction.name='View Import History';end
UPDATE `gibbonModule` SET entryURL='snapshot_manage.php' WHERE name='Data Admin';end
";

//v1.5.01
$count++;
$sql[$count][0]="1.5.01" ;
$sql[$count][1]="";

//v1.6.00
$count++;
$sql[$count][0]="1.6.00" ;
$sql[$count][1]="";

//v1.6.01
$count++;
$sql[$count][0]="1.6.01" ;
$sql[$count][1]="
UPDATE `gibbonAction` SET `URLList`='records_manage.php,records_orphaned.php,records_duplicates.php,export_run.php' WHERE name='Manage Records' AND gibbonModuleID=(SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin');end";

//v1.6.02
$count++;
$sql[$count][0]="1.6.02" ;
$sql[$count][1]="";

//v1.6.03
$count++;
$sql[$count][0]="1.6.03" ;
$sql[$count][1]="";

//v1.7.00
$count++;
$sql[$count][0]="1.7.00" ;
$sql[$count][1]="";

//v1.7.01
$count++;
$sql[$count][0]="1.7.01" ;
$sql[$count][1]="";

//v1.7.02
$count++;
$sql[$count][0]="1.7.02" ;
$sql[$count][1]="";

//v1.7.03
$count++;
$sql[$count][0]="1.7.03" ;
$sql[$count][1]="";

//v1.8.00
$count++;
$sql[$count][0]="1.8.00" ;
$sql[$count][1]="";

//v1.9.00
$count++;
$sql[$count][0]="1.9.00" ;
$sql[$count][1]="
INSERT INTO `gibbonAction` (`gibbonModuleID`, `name`, `precedence`, `category`, `description`, `URLList`, `entryURL`, `defaultPermissionAdmin`, `defaultPermissionTeacher`, `defaultPermissionStudent`, `defaultPermissionParent`, `defaultPermissionSupport`, `categoryPermissionStaff`, `categoryPermissionStudent`, `categoryPermissionParent`, `categoryPermissionOther`) VALUES ((SELECT gibbonModuleID FROM gibbonModule WHERE name='Data Admin'), 'Export Files', 0, 'Files', '', 'tools_fileExport.php', 'tools_fileExport.php', 'Y', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N') ;end
INSERT INTO `gibbonPermission` (`permissionID` ,`gibbonRoleID` ,`gibbonActionID`) VALUES (NULL , '1', (SELECT gibbonActionID FROM gibbonAction JOIN gibbonModule ON (gibbonAction.gibbonModuleID=gibbonModule.gibbonModuleID) WHERE gibbonModule.name='Data Admin' AND gibbonAction.name='Export Files'));end
CREATE TABLE `dataAdminExportLog` (`exportLogID` int(10) unsigned zerofill NOT NULL AUTO_INCREMENT,`gibbonPersonID` int(10) unsigned zerofill NOT NULL,`timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,`type` varchar(60) NULL,`description` varchar(255) NULL,`fileName` varchar(90) NULL,`filePath` varchar(255) NULL,`success` INT NOT NULL DEFAULT 0, PRIMARY KEY (`exportLogID`), UNIQUE KEY(`gibbonPersonID`, `filePath`)) ENGINE=MyISAM DEFAULT CHARSET=utf8;end

";

//v1.10.00
$count++;
$sql[$count][0]="1.10.00" ;
$sql[$count][1]="";

//v1.10.01
$count++;
$sql[$count][0]="1.10.01" ;
$sql[$count][1]="";

//v1.10.02
$count++;
$sql[$count][0]="1.10.02" ;
$sql[$count][1]="";
