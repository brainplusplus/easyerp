<?php

namespace App\Helpers;
class EzTypeHelper {
    public static function getAllModel($folders = []) {
        $folderPath = "models";
        $extensionPath = "mod";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $name = str_replace(".{$extensionPath}","",$filename);
                $id = "{$type}-{$moduleName}-{$name}";
                $json = json_decode(file_get_contents($file), true);
                $table = $json['table'] ?? false;
                $table_name = "";
                $label = "";
                if($table) {
                    $table_name = $table['name'] ?? "";
                    $label = $table['comment'] ?? "";
                }
                $namespace = $json['namespace'] ?? "";
                $label_namespace = str_replace(self::getPrefixNamespace($type,$moduleName,$namespace),"", $namespace);
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'name' => $name,
                    'label_namespace' => $label_namespace,
                    'namespace' => $json['namespace'] ?? "",
                    'label' => $label ?? "",
                    'table_name' => $table_name,
                    'pk_trait' => $json['pk_trait'] ?? "",
                    'pk_trait_fields' => json_encode($json['pk_trait_fields'] ?? []),
                    'columns' => json_encode($json['columns'] ?? []),
                    'relations' => json_encode($json['relations'] ?? []),
                    'triggers' => json_encode($json['triggers'] ?? []),
                    'option' => json_encode($json['option'] ?? []),
                ];
            }
        }

        return $result;
    }

    public static function getPrefixNamespace($type, $moduleName, $currentNamespace) {
        $prefixNamespace = "";
        if ($type == "main") {
            $prefixNamespace = "App\\Models";
        }else{
            $moduleList = IrModuleHelper::getModuleList();
            $defaultModuleName = $moduleName;
            if(empty($defaultModuleName) || $defaultModuleName == "App"){
                foreach ($moduleList as $moduleName => $active) {
                    $defaultModuleName = $moduleName;
                    break;
                }
            }
            $prefixNamespace = "Modules\\{$moduleName}\\Models";
        }
        if($currentNamespace != $prefixNamespace){
            $prefixNamespace .= "\\";
        }
        return $prefixNamespace;
    }

    public static function getAllResource($folders = []) {
        $folderPath = "resources";
        $extensionPath = "res";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllForm($folders = []) {
        $folderPath = "components";
        $extensionPath = "frm";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllTable($folders = []) {
        $folderPath = "components";
        $extensionPath = "tab";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllMigration($folders = []) {
        $folderPath = "migrations";
        $extensionPath = "migrate";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllWidget($folders = []) {
        $folderPath = "widgets";
        $extensionPath = "widget";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllPage($folders = []) {
        $folderPath = "pages";
        $extensionPath = "page";
        if(count($folders) == 0) {
            $folders = self::getAllFolders();
        }
        $result = [];

        foreach ($folders as $folder) {
            $type = $folder['type'];
            $moduleName = $folder['module_name'];

            if ($type === 'main') {
                $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } elseif ($type === 'module') {
                $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            } else {
                continue;
            }

            $files = glob($path . DIRECTORY_SEPARATOR . "*.{$extensionPath}.json");

            foreach ($files as $file) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $resFileName = str_replace(".{$extensionPath}","",$filename);
                $names = explode(".", $resFileName);
                $hasModel = count($names) > 1;
                $modelName = $hasModel ? $names[0] : null;
                $name = $hasModel ? $names[1] : $names[0];
                $id = $hasModel ? "{$type}-{$moduleName}-{$modelName}-{$name}" : "{$type}-{$moduleName}-{$name}";
                $modelId = $hasModel ?  "{$type}-{$moduleName}-{$modelName}" : null;
                $result[] = [
                    'id' => $id,
                    'type' => $type,
                    'module_name' => $moduleName,
                    'model_id' => $modelId,
                    'model_name' => $modelName,
                    'name' => $name,
                ];
            }
        }

        return $result;
    }

    public static function getAllFolders()
    {
        $folders = [
            ["type" => "main", "module_name" => "App", "active" => true],
        ];
        $moduleList = IrModuleHelper::getModuleList();
        foreach ($moduleList as $moduleName => $active) {
            $folders[] = ["type" => "module", "module_name" => $moduleName, "active" => $active];
        }
        return $folders;
    }
}
