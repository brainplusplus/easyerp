<?php

namespace App\Models\EzTypes;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Helpers\EzTypeHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use stdClass;
use Sushi\Sushi;

class EzTypeModel extends Model
{
    use HasFactory, Sushi;
    protected $fillable = [
        'id',
        'type',
        'module_name',
        'label_namespace',
        'namespace',
        'table_name',
        'name',
        'label',
        'pk_trait',
        'pk_trait_fields',
        'columns',
        'relations',
        'triggers',
        'option',
    ];

    protected $schema = [
        'id' => 'string',
        'type' => 'string',
        'module_name' => 'string',
        'label_namespace' => 'string',
        'namespace' => 'string',
        'table_name' => 'string',
        'name' => 'string',
        'label' => 'string',
        'pk_trait' => 'string',
        'pk_trait_fields' => 'json',
        'columns' => 'json',
        'relations' => 'json',
        'triggers' => 'json',
        'option' => 'json',
    ];

    protected $casts = [
        'pk_trait_fields' => JsonArray::class,
        'columns' => JsonArray::class,
        'relations' => JsonArray::class,
        'triggers' => JsonArray::class,
        'option' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
    public $incrementing = false;
    protected $keyType = 'string';


    public function getRows()
    {
        return EzTypeHelper::getAllModel();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            // Logika sebelum record dibuat
            self::creatingOrUpdating($data);
        });

        static::created(function ($data) {
            // Logika setelah record dibuat
        });

        static::updating(function ($data) {
           self::creatingOrUpdating($data);
        });
    }

    public static function creatingOrUpdating($data)
    {
        $folderPath = "models";
        $type = $data->type;
        $moduleName = $data->module_name;
        $name = $data->table_name;
        $data->id = "{$type}-{$moduleName}-{$name}";
        if ($type === 'main') {
            $path = base_path() . DIRECTORY_SEPARATOR . 'eztype';
            if(!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $path = base_path() . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            if(!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } elseif ($type === 'module') {
            $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype';
            if(!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $path = module_path($moduleName) . DIRECTORY_SEPARATOR . 'eztype' . DIRECTORY_SEPARATOR . $folderPath;
            if(!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        }
        $path = $path.DIRECTORY_SEPARATOR.$name.'.mod.json';
        $json = new \stdClass();
        $json->namespace = $data->namespace;
        $json->name = $data->name;
        $json->pk_trait = $data->pk_trait;
        $json->pk_trait_fields = $data->pk_trait_fields;
        $json->table = new \stdClass();
        $json->table->name = $data->table_name;
        $json->table->comment = $data->label;
        $columns = [];
        foreach($data->columns as $column) {
            if(empty($column['length'])){
                unset($column['length']);
            }
            if(empty($column['default'])){
                unset($column['default']);
            }
            if(empty($column['precision'])){
                unset($column['precision']);
            }
            if(empty($column['scale'])){
                unset($column['scale']);
            }
            $columns[] = $column;
        }
        $json->columns = $columns;
        $relations = [];
        if(count($data->relations) > 0) {
            $json->relations = $data->relations;
        }
        if(count($data->triggers) > 0) {
            $json->triggers = $data->triggers;
        }
        if(count($data->option) > 0) {
            $json->option = $data->option;
        }
        file_put_contents($path, json_encode($json,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ));
    }

    public function resources()
    {
        return $this->hasMany(EzTypeResource::class, 'model_id','id');
    }

    public function forms()
    {
        return $this->hasMany(EzTypeForm::class, 'model_id','id');
    }

    public function tables()
    {
        return $this->hasMany(EzTypeTable::class, 'model_id','id');
    }

    public function pages()
    {
        return $this->hasMany(EzTypePage::class, 'model_id','id');
    }

    public function widgets()
    {
        return $this->hasMany(EzTypeWidget::class, 'model_id','id');
    }

    public function migrations()
    {
        return $this->hasMany(EzTypeMigration::class, 'model_id','id');
    }

    protected function newRelatedInstance($class)
    {
        return tap(new $class, function ($instance) use ($class) {
            if (!$instance->getConnectionName()) {
                $instance->setConnection($this->getConnectionResolver()->getDefaultConnection());
                parent::newRelatedInstance($class);
            }
        });
    }
}
