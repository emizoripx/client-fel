<?php

namespace EmizorIpx\ClientFel\Models;

use EmizorIpx\ClientFel\Exceptions\ClientFelException;
use EmizorIpx\ClientFel\Models\Parametric\Country;
use EmizorIpx\ClientFel\Models\Parametric\Currency;
use EmizorIpx\ClientFel\Models\Parametric\IdentityDocumentType;
use EmizorIpx\ClientFel\Models\Parametric\PaymentMethod;
use EmizorIpx\ClientFel\Models\Parametric\SINProduct;
use EmizorIpx\ClientFel\Models\Parametric\RevocationReason;
use EmizorIpx\ClientFel\Models\Parametric\SectorDocumentTypes;
use EmizorIpx\ClientFel\Models\Parametric\Unit;
use EmizorIpx\ClientFel\Utils\TypeParametrics;
use Carbon\Carbon;
use DateTime;
use EmizorIpx\ClientFel\Models\Parametric\FelRoomType;
use Illuminate\Support\Facades\DB;

class FelParametric
{



    public static function create($type, $data, $company_id = null)
    {
        switch ($type) {
            case TypeParametrics::ACTIVIDADES:
                $data_ = array();
                foreach($data as $d) {
                    $item = [
                        "company_id" => $company_id,
                        "codigo" => $d['codigo'],
                        "descripcion" => $d['descripcion'],
                        "tipoActividad" => $d['tipoActividad'],
                    ];
                    if (isset($d['updated_at'])) {
                        $item['updated_at'] = $d['updated_at'];
                    }
                    $data_[] = $item;
                }
                return FelActivity::insert(static::addTimeStamp($data_));
                break;
            case TypeParametrics::LEYENDAS:
                $data_ = array();
                foreach($data as $d) {
                    $item = [
                        "company_id" => $company_id,
                        "codigo" => $d['codigo'],
                        "codigoActividad" => $d['codigoActividad'],
                        "descripcion" => $d['descripcion'],
                    ];
                    if (isset($d['updated_at'])) {
                        $item['updated_at'] = $d['updated_at'];
                    }
                    $data_[] = $item;
                }
                
                return FelCaption::insert(static::addTimeStamp($data_));
                break;
            case TypeParametrics::MONEDAS:
                return Currency::insert(static::addTimeStamp($data));
                break;

            case TypeParametrics::METODOS_DE_PAGO:
                return PaymentMethod::insert(static::addTimeStamp($data));
                break;
            case TypeParametrics::PAISES:
                return Country::insert(static::addTimeStamp($data));
                break;
            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD:
                return IdentityDocumentType::insert(static::addTimeStamp($data));
                break;
            case TypeParametrics::MOTIVO_ANULACION:
                return RevocationReason::insert(static::addTimeStamp($data));
                break;
            case TypeParametrics::UNIDADES:
                return Unit::insert(static::addTimeStamp($data));
                break;
            case TypeParametrics::PRODUCTOS_SIN:

                $data_ = array();
                foreach($data as $d) { 
                    $item = [
                        "company_id" => $company_id,
                        "codigo" => $d['codigo'],
                        "codigoActividad" => $d['codigoActividad'],
                        "descripcion" => $d['descripcion'],
                    ];
                    if (isset($d['updated_at'])) {
                        $item['updated_at'] = $d['updated_at'];
                    }
                    $data_[] = $item;
                }
                return SINProduct::insert(static::addTimeStamp($data_));
                break;
            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR:

                $data_ = array();
                foreach($data as $d) { 
                    $item = [
                        "company_id" => $company_id,
                        "codigoSucursal" => $d['codigoSucursal'],
                        "codigo" => isset($d['codigoDocumentSector']) ? $d['codigoDocumentSector'] : $d['codigo'],
                        "documentoSector" => $d['documentoSector'],
                        "tipoFactura" => $d['tipoFactura'],
                    ];
                    if (isset($d['updated_at'])) {
                        $item['updated_at'] = $d['updated_at'];
                    }
                    $data_[] = $item;
                }
                return SectorDocumentTypes::insert(static::addTimeStamp($data_));
                break;
            case TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR:

                $data_ = array();
                foreach($data as $d) { 
                    $item = [
                        "company_id" => $company_id,
                        "codigoActividad" => $d['codigoActividad'],
                        "actividad" => $d['actividad'],
                        "codigoDocumentoSector" => isset($d['codigoDocumentoSector']) ? $d['codigoDocumentoSector'] : $d['codigo'],
                        "tipoDocumentoSector" => $d['tipoDocumentoSector'],
                        "documentoSector" => isset($d['documentoSector']) ? $d['documentoSector'] : $d['descripcion'],
                    ];
                    if (isset($d['updated_at'])) {
                        $item['updated_at'] = $d['updated_at'];
                    }
                    $data_[] = $item;
                }
                return FelActivityDocumentSector::insert(static::addTimeStamp($data_));
                break;
            case TypeParametrics::TIPOS_HABITACION :
                return FelRoomType::insert(static::addTimeStamp($data));
                break;
            default:
                throw new ClientFelException("No existe el tipo este metodo");
                break;
        }
    }

    public static function addTimeStamp($data)
    {
        $data_added = [];

        foreach($data as $d) {
            if(isset($d['isActive'])){
                unset($d['isActive']);
            }
            $d["updated_at"] = isset($d['updated_at']) && !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : Carbon::now('America/La_Paz')->toDateTimeString();
            $d["created_at"] = Carbon::now('America/La_Paz')->toDateTimeString();
            $data_added[] = $d;
        }
        return $data_added;
    }

    public static function index($type, $company_id)
    {
        switch ($type) {
            case TypeParametrics::ACTIVIDADES:
                $query = FelActivity::whereCompanyId($company_id)->orderBy('descripcion');
                break;
            case TypeParametrics::LEYENDAS:
                $query = FelCaption::whereCompanyId($company_id)->whereDisabled(0)->orderBy('descripcion');
                break;
            case TypeParametrics::MONEDAS:
                if ( $company_id == 568 ) { // COTEOR IN PRODUCTION
                    $query = Currency::whereIn('codigo',[1,2])->orderBy('descripcion');
                }else {
                    $query = Currency::orderBy('descripcion');
                }
                break;
            case TypeParametrics::METODOS_DE_PAGO:
                if ($company_id == 568 || $company_id == 288) { // COTEOR, sobodaycom IN PRODUCTION
                    $query = PaymentMethod::whereIn('codigo', [1, 3, 7, 8])->orderBy('descripcion');
                } else {
                    $query = PaymentMethod::orderBy('descripcion');
                }
                break;
            case TypeParametrics::PAISES:
                $query = Country::orderBy('descripcion');
                break;
            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD:
                $query = IdentityDocumentType::orderBy('descripcion');
                break;
            case TypeParametrics::MOTIVO_ANULACION:
                $query = RevocationReason::orderBy('descripcion');
                break;
            case TypeParametrics::UNIDADES:
                $query = Unit::orderBy('descripcion');
                break;
            case TypeParametrics::PRODUCTOS_SIN:
                $query = SINProduct::whereCompanyId($company_id)->orderBy('descripcion');
                break;
            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR:
                $query = SectorDocumentTypes::whereCompanyId($company_id);
                break;
            case TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR:
                $query = FelActivityDocumentSector::whereCompanyId($company_id)->orderBy('actividad');
                break;
            case TypeParametrics::TIPOS_HABITACION:
                $query = FelRoomType::orderBy('descripcion');
                break;
            default:
                throw new ClientFelException("No existe el tipo este metodo");
                break;
        }

        // TODO: add logic in frontend to cached parametrics and then uncomment
        // if (request()->has('updated_at') && request()->input('updated_at') > 0) {
        //     $query->where('updated_at', '>=', date('Y-m-d H:i:s', intval(request()->input('updated_at'))));
        // }

        return $query->get();
    }

    public static function existsParametric($type, $company_id){
        switch ($type) {
            case TypeParametrics::ACTIVIDADES:
                $activity = FelActivity::where('company_id',$company_id)->first();
                return is_null($activity);
                break;
            
            case TypeParametrics::LEYENDAS:
                $caption = FelCaption::whereCompanyId($company_id)->first();
                return is_null($caption);
                break;
            
            case TypeParametrics::MONEDAS:
                // TODO: find another way to do it
                
                $currencies = Currency::first();
                return is_null($currencies);

                break;
            
            case TypeParametrics::METODOS_DE_PAGO:
                $payment = PaymentMethod::first();
                return is_null($payment);
                break;
            
            case TypeParametrics::PAISES:
                $country  = Country::first();
                return is_null($country);
                break;
            
            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD:
                $identityDocument = IdentityDocumentType::first();
                return is_null($identityDocument);
                break;
            
            case TypeParametrics::MOTIVO_ANULACION:
                $revocationReason = RevocationReason::first();
                return is_null($revocationReason);
                break;
            
            case TypeParametrics::UNIDADES:
                $units = Unit::first();
                return is_null($units);
                break;
            case TypeParametrics::PRODUCTOS_SIN:
                $products = SINProduct::whereCompanyId($company_id)->first();
                return is_null($products);
                break;
            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR:
                $sector_documents = SectorDocumentTypes::whereCompanyId($company_id)->first();
                return is_null($sector_documents);
                break;
            case TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR:
                $activity_sector_documents = FelActivityDocumentSector::whereCompanyId($company_id)->first();
                return is_null($activity_sector_documents);
                break;
            case TypeParametrics::TIPOS_HABITACION:
                $room_type = FelRoomType::first();
                return is_null($room_type);
                break;
            
            default:
                throw new ClientFelException("No existe el tipo de parametrica");
                break;
        }
    }

    public static function createOrUpdate($type, $data, $company_id = null){
        $unlinked = 0;
        $action = "updated";
        $updatedAt = isset($data['updated_at']) && !empty($data['updated_at']) ? Carbon::parse($data['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : Carbon::now('America/La_Paz')->toDateTimeString();

        switch ($type) {
            case TypeParametrics::ACTIVIDADES:

                    $felActivity = FelActivity::where('company_id', $company_id)->where('codigo', $data['codigo'])->first();

                    if(is_null($felActivity)){

                        unset($data['isActive']);
                        static::create($type, [$data], $company_id);
                        $action = "created";
                    }
                    elseif ( !is_null($felActivity) && $data['isActive'] == false) {
                        $felActivity->delete();
                        $action = "deleted";
                        $unlinked = \EmizorIpx\ClientFel\Models\FelSyncProduct::where('company_id', $company_id)->where('codigo_actividad_economica', $data['codigo'])->update(['codigo_actividad_economica' => null, 'codigo_producto_sin' => null]);
                    } 
                    else{
                        $felActivity->update([
                            'codigo' => $data['codigo'],
                            'descripcion' => $data['descripcion'],
                            'tipoActividad' => $data['tipoActividad'],
                            'updated_at' => $updatedAt
                        ]);
                    }
                break;
            case TypeParametrics::LEYENDAS:
                    $felCaption = FelCaption::where('company_id', $company_id)->where('codigo', $data['codigo'])->where('codigoActividad', $data['codigoActividad'])->first();

                    if(is_null($felCaption)){
                        unset($data['isActive']);
                        static::create($type, [$data], $company_id);
                        $action = "created";
                    }
                    elseif (!is_null($felCaption) && $data['isActive'] == false) {
                        $felCaption->delete();
                        $action = "deleted";
                    }
                    else{
                        $felCaption->update([
                            'codigo' => $data['codigo'],
                            'descripcion' => $data['descripcion'],
                            'codigoActividad' => $data['codigoActividad'],
                            'updated_at' => $updatedAt
                        ]);
                    }
                break;
            case TypeParametrics::PRODUCTOS_SIN:

                $sinProduct = SINProduct::where('company_id', $company_id)->where('codigo', $data['codigo'])->where('codigoActividad', $data['codigoActividad'])->first();

                if(is_null($sinProduct)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($sinProduct) && $data['isActive'] == false) {
                    $sinProduct->delete();
                        $action = "deleted";
                    $unlinked = \EmizorIpx\ClientFel\Models\FelSyncProduct::where('company_id', $company_id)->where('codigo_producto_sin', $data['codigo'])->update(['codigo_producto_sin' => null]);
                }
                else {
                    $sinProduct->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'codigoActividad' => $data['codigoActividad'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR:

                $felActivityDocumentSector = FelActivityDocumentSector::where('company_id', $company_id)->where('codigoDocumentoSector', $data['codigo'])->where('codigoActividad', $data['codigoActividad'])->first();

                if(is_null($felActivityDocumentSector)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($felActivityDocumentSector) && $data['isActive'] == false) {
                    $felActivityDocumentSector->delete();
                        $action = "deleted";
                }
                else {
                    $felActivityDocumentSector->update([
                        'codigoDocumentoSector' => $data['codigo'],
                        'actividad' => $data['actividad'],
                        'codigoActividad' => $data['codigoActividad'],
                        'documentoSector' => $data['descripcion'],
                        'tipoDocumentoSector' => $data['tipoDocumentoSector'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR:

                $felSectorDocument = SectorDocumentTypes::where('company_id', $company_id)->where('codigo', $data['codigoDocumentSector'])->where('codigoSucursal', $data['codigoSucursal'])->first();

                if(is_null($felSectorDocument)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($felSectorDocument) && $data['isActive'] == false) {
                    $felSectorDocument->delete();
                        $action = "deleted";
                }
                else {
                    $felSectorDocument->update([
                        'codigoSucursal' => $data['codigoSucursal'],
                        'codigo' => $data['codigoDocumentSector'],
                        'documentoSector' => $data['documentoSector'],
                        'tipoFactura' => $data['tipoFactura'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::MOTIVO_ANULACION:

                $motivoAnulacion = RevocationReason::where('codigo', $data['codigo'])->first();

                if(is_null($motivoAnulacion)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($motivoAnulacion) && $data['isActive'] == false) {
                    $motivoAnulacion->delete();
                        $action = "deleted";
                }
                else {
                    $motivoAnulacion->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::PAISES:

                $pais = Country::where('codigo', $data['codigo'])->first();

                if(is_null($pais)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($pais) && $data['isActive'] == false) {
                    $pais->delete();
                        $action = "deleted";
                }
                else {
                    $pais->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD:

                $documentIdentidad = IdentityDocumentType::where('codigo', $data['codigo'])->first();

                if(is_null($documentIdentidad)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($documentIdentidad) && $data['isActive'] == false) {
                    $documentIdentidad->delete();
                        $action = "deleted";
                }
                else {
                    $documentIdentidad->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::METODOS_DE_PAGO:

                $metodosPago = PaymentMethod::where('codigo', $data['codigo'])->first();

                if(is_null($metodosPago)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($metodosPago) && $data['isActive'] == false) {
                    $metodosPago->delete();
                        $action = "deleted";
                }
                else {
                    $metodosPago->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::MONEDAS:

                $currency = Currency::where('codigo', $data['codigo'])->first();

                if(is_null($currency)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($currency) && $data['isActive'] == false) {
                    $currency->delete();
                        $action = "deleted";
                }
                else {
                    $currency->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::UNIDADES:

                $unit = Unit::where('codigo', $data['codigo'])->first();

                if(is_null($unit)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($unit) && $data['isActive'] == false) {
                    $unit->delete();
                        $action = "deleted";
                    $unlinked = \EmizorIpx\ClientFel\Models\FelSyncProduct::where('company_id', $company_id)->where('codigo_unidad', $data['codigo'])->update(['codigo_unidad' => null, 'nombre_unidad' => null]);
                }
                else {
                    $unit->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            case TypeParametrics::TIPOS_HABITACION:

                $room_type = FelRoomType::where('codigo', $data['codigo'])->first();

                if(is_null($room_type)){
                    unset($data['isActive']);
                    static::create($type, [$data], $company_id);
                        $action = "created";
                }
                elseif (!is_null($room_type) && $data['isActive'] == false) {
                    $room_type->delete();
                        $action = "deleted";
                }
                else {
                    $room_type->update([
                        'codigo' => $data['codigo'],
                        'descripcion' => $data['descripcion'],
                        'updated_at' => $updatedAt
                    ]);
                }

                break;
            
            default:
                throw new ClientFelException("No existe el tipo este metodo");
                break;
        }

        return ["action" => $action, "unlinked" => $unlinked];
    }

    public static function getUpdatedAt($type, $company_id){
        switch ($type) {
            case TypeParametrics::ACTIVIDADES:
                $updated_at = FelActivity::where('company_id', $company_id)->orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime($updated_at);
                
                break;
            case TypeParametrics::LEYENDAS:
                $updated_at = FelCaption::where('company_id', $company_id)->orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( $updated_at );

                break;
            case TypeParametrics::PRODUCTOS_SIN:
                $updated_at = SINProduct::where('company_id', $company_id)->orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime($updated_at);

                break;
            case TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR:
                $updated_at = FelActivityDocumentSector::where('company_id', $company_id)->orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR:
                $updated_at = SectorDocumentTypes::where('company_id', $company_id)->orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::MOTIVO_ANULACION:
                $updated_at = RevocationReason::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::PAISES:
                $updated_at = Country::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD:
                $updated_at = IdentityDocumentType::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::METODOS_DE_PAGO:
                $updated_at = PaymentMethod::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::MONEDAS:
                $updated_at = Currency::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::UNIDADES:
                $updated_at = Unit::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            case TypeParametrics::TIPOS_HABITACION:
                $updated_at = FelRoomType::orderByDesc('updated_at')->pluck('updated_at')->first();
                return strtotime( strval( $updated_at));

                break;
            
            default:
                throw new ClientFelException("No existe el tipo este metodo");
                break;
        }
    }

    public static function batchUpdate($modelClass, array $rows, array $fields)
    {
        if (empty($rows)) {
            return 0;
        }

        $count = 0;
        foreach (array_chunk($rows, 250) as $chunk) {
            $ids = array_column($chunk, 'id');
            $cases = [];
            $bindings = [];

            foreach ($fields as $field) {
                $caseSql = "{$field} = CASE id ";
                foreach ($chunk as $row) {
                    if (array_key_exists($field, $row)) {
                        $caseSql .= "WHEN ? THEN ? ";
                        $bindings[] = $row['id'];
                        $bindings[] = $row[$field];
                    }
                }
                $caseSql .= "ELSE {$field} END";
                $cases[] = $caseSql;
            }

            $sql = "UPDATE " . (new $modelClass)->getTable() . " SET " . implode(', ', $cases) . " WHERE id IN (" . implode(',', array_fill(0, count($ids), '?')) . ")";
            $bindings = array_merge($bindings, $ids);

            \DB::update($sql, $bindings);
            $count += count($chunk);
        }

        return $count;
    }

    public static function saveParametrics($type, $company_id, $data, $is_full_sync = false){
        $stats = ['upserted' => 0, 'deleted' => 0, 'unlinked' => 0];
        $totalReceived = is_array($data) ? count($data) : 0;
        \Log::info("SYNC_PARAMETRICS: Procesando $type para empresa [$company_id]. Registros recibidos: $totalReceived.");

        try {
            \DB::transaction(function() use ($type, $company_id, $data, $is_full_sync, &$stats) {
                if ($type === TypeParametrics::PRODUCTOS_SIN) {
                    $existing = SINProduct::where('company_id', $company_id)
                        ->select('id', 'codigo', 'codigoActividad', 'descripcion', 'updated_at')
                        ->get()
                        ->keyBy(function($i) { return (string)$i->codigo . '_' . (string)$i->codigoActividad; });
                    $toInsert = []; $toUpdate = []; $toDelete = [];
                    $incomingKeys = [];
                    foreach ($data as $d) {
                        $key = (string)$d['codigo'] . '_' . (string)$d['codigoActividad'];
                        $incomingKeys[$key] = true;
                        if (isset($d['isActive']) && $d['isActive'] == false) {
                            $toDelete[] = ['codigo' => (string)$d['codigo'], 'codigoActividad' => (string)$d['codigoActividad']];
                        } else {
                            $incomingUpdatedAt = isset($d['updated_at']) && !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : null;
                            if ($existing->has($key)) {
                                if ($existing[$key]->descripcion != $d['descripcion'] || ($incomingUpdatedAt && $existing[$key]->updated_at != $incomingUpdatedAt)) {
                                    $toUpdate[] = [
                                        'id' => $existing[$key]->id,
                                        'descripcion' => $d['descripcion'],
                                        'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                    ];
                                }
                            } else {
                                $toInsert[] = [
                                    'company_id' => $company_id, 
                                    'codigo' => (string)$d['codigo'], 
                                    'codigoActividad' => (string)$d['codigoActividad'],
                                    'descripcion' => $d['descripcion'],
                                    'created_at' => Carbon::now('America/La_Paz')->toDateTimeString(),
                                    'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                ];
                            }
                        }
                    }
                    if ($is_full_sync && count($data) > 0) {
                        foreach ($existing as $key => $e) {
                            if (!isset($incomingKeys[$key])) {
                                $toDelete[] = ['codigo' => (string)$e->codigo, 'codigoActividad' => (string)$e->codigoActividad];
                            }
                        }
                    }

                    if (!empty($toDelete)) {
                        $toDelete = array_unique($toDelete, SORT_REGULAR);
                        $groupedByActividad = [];
                        $allCodigos = [];
                        foreach ($toDelete as $d) {
                            $groupedByActividad[$d['codigoActividad']][] = $d['codigo'];
                            $allCodigos[] = $d['codigo'];
                        }

                        foreach ($groupedByActividad as $codAct => $codigos) {
                            foreach (array_chunk($codigos, 500) as $chunkCodigos) {
                                SINProduct::where('company_id', $company_id)
                                    ->where('codigoActividad', $codAct)
                                    ->whereIn('codigo', $chunkCodigos)
                                    ->delete();
                            }
                        }

                        $allCodigos = array_unique($allCodigos);
                        foreach (array_chunk($allCodigos, 500) as $chunkCodigos) {
                            $stats['unlinked'] += \EmizorIpx\ClientFel\Models\FelSyncProduct::where('company_id', $company_id)
                                ->whereIn('codigo_producto_sin', $chunkCodigos)
                                ->update(['codigo_producto_sin' => null]);
                        }

                        $stats['deleted'] += count($toDelete);
                    }

                    if (!empty($toInsert)) {
                        foreach (array_chunk($toInsert, 500) as $chunk) { 
                            SINProduct::insert($chunk); 
                        }
                        $stats['upserted'] += count($toInsert);
                    }

                    if (!empty($toUpdate)) {
                        $stats['upserted'] += static::batchUpdate(SINProduct::class, $toUpdate, ['descripcion', 'updated_at']);
                    }

                } elseif ($type === TypeParametrics::LEYENDAS) {
                    $existing = FelCaption::where('company_id', $company_id)
                        ->select('id', 'codigo', 'codigoActividad', 'descripcion', 'updated_at')
                        ->get()
                        ->keyBy(function($i) { return (string)$i->codigo . '_' . (string)$i->codigoActividad; });
                    $toInsert = []; $toUpdate = []; $toDelete = [];
                    $incomingKeys = [];
                    foreach ($data as $d) {
                        $key = (string)$d['codigo'] . '_' . (string)$d['codigoActividad'];
                        $incomingKeys[$key] = true;
                        if (isset($d['isActive']) && $d['isActive'] == false) {
                            $toDelete[] = ['codigo' => (string)$d['codigo'], 'codigoActividad' => (string)$d['codigoActividad']];
                        } else {
                            $incomingUpdatedAt = isset($d['updated_at']) && !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : null;
                            if ($existing->has($key)) {
                                if ($existing[$key]->descripcion != $d['descripcion'] || ($incomingUpdatedAt && $existing[$key]->updated_at != $incomingUpdatedAt)) {
                                    $toUpdate[] = [
                                        'id' => $existing[$key]->id,
                                        'descripcion' => $d['descripcion'],
                                        'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                    ];
                                }
                            } else {
                                $toInsert[] = [
                                    'company_id' => $company_id, 
                                    'codigo' => (string)$d['codigo'], 
                                    'codigoActividad' => (string)$d['codigoActividad'],
                                    'descripcion' => $d['descripcion'],
                                    'created_at' => Carbon::now('America/La_Paz')->toDateTimeString(),
                                    'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                ];
                            }
                        }
                    }

                    if ($is_full_sync && count($data) > 0) {
                        foreach ($existing as $key => $e) {
                            if (!isset($incomingKeys[$key])) {
                                $toDelete[] = ['codigo' => (string)$e->codigo, 'codigoActividad' => (string)$e->codigoActividad];
                            }
                        }
                    }

                    if (!empty($toDelete)) {
                        $toDelete = array_unique($toDelete, SORT_REGULAR);
                        $groupedByActividad = [];
                        foreach ($toDelete as $d) {
                            $groupedByActividad[$d['codigoActividad']][] = $d['codigo'];
                        }
                        foreach ($groupedByActividad as $codAct => $codigos) {
                            foreach (array_chunk($codigos, 500) as $chunkCodigos) {
                                FelCaption::where('company_id', $company_id)
                                    ->where('codigoActividad', $codAct)
                                    ->whereIn('codigo', $chunkCodigos)
                                    ->delete();
                            }
                        }
                        $stats['deleted'] += count($toDelete);
                    }
                    if (!empty($toInsert)) { 
                        foreach (array_chunk($toInsert, 500) as $chunk) { 
                            FelCaption::insert($chunk); 
                        } 
                        $stats['upserted'] += count($toInsert); 
                    }
                    if (!empty($toUpdate)) {
                        $stats['upserted'] += static::batchUpdate(FelCaption::class, $toUpdate, ['descripcion', 'updated_at']);
                    }

                } elseif ($type === TypeParametrics::ACTIVIDADES) {
                    $existing = FelActivity::where('company_id', $company_id)
                        ->select('id', 'codigo', 'descripcion', 'tipoActividad', 'updated_at')
                        ->get()
                        ->keyBy(function($i) { return (string)$i->codigo; });
                    $toInsert = []; $toUpdate = []; $toDelete = [];
                    $incomingKeys = [];
                    foreach ($data as $d) {
                        $codigoStr = (string)$d['codigo'];
                        $incomingKeys[$codigoStr] = true;
                        if (isset($d['isActive']) && $d['isActive'] == false) {
                            $toDelete[] = $codigoStr;
                        } else {
                            $incomingUpdatedAt = isset($d['updated_at']) && !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : null;
                            if ($existing->has($codigoStr)) {
                                if ($existing[$codigoStr]->descripcion != $d['descripcion'] || $existing[$codigoStr]->tipoActividad != $d['tipoActividad'] || ($incomingUpdatedAt && $existing[$codigoStr]->updated_at != $incomingUpdatedAt)) {
                                    $toUpdate[] = [
                                        'id' => $existing[$codigoStr]->id,
                                        'descripcion' => $d['descripcion'],
                                        'tipoActividad' => $d['tipoActividad'],
                                        'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                    ];
                                }
                            } else {
                                $toInsert[] = [
                                    'company_id' => $company_id, 
                                    'codigo' => $codigoStr, 
                                    'tipoActividad' => $d['tipoActividad'],
                                    'descripcion' => $d['descripcion'],
                                    'created_at' => Carbon::now('America/La_Paz')->toDateTimeString(),
                                    'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                ];
                            }
                        }
                    }

                    if ($is_full_sync && count($data) > 0) {
                        foreach ($existing as $key => $e) {
                            if (!isset($incomingKeys[$key])) {
                                $toDelete[] = (string)$e->codigo;
                            }
                        }
                    }

                    if (!empty($toDelete)) {
                        $toDelete = array_values(array_unique($toDelete));
                        \Log::warning("SYNC_PARAMETRICS: Actividades dadas de baja / eliminadas para company [$company_id]: " . implode(', ', $toDelete));
                        foreach (array_chunk($toDelete, 500) as $chunk) {
                            FelActivity::where('company_id', $company_id)->whereIn('codigo', $chunk)->delete();
                            $stats['unlinked'] += \EmizorIpx\ClientFel\Models\FelSyncProduct::where('company_id', $company_id)
                                ->whereIn('codigo_actividad_economica', $chunk)
                                ->update(['codigo_actividad_economica' => null, 'codigo_producto_sin' => null]);
                        }
                        $stats['deleted'] += count($toDelete);
                    }
                    if (!empty($toInsert)) { 
                        foreach (array_chunk($toInsert, 500) as $chunk) { 
                            FelActivity::insert($chunk); 
                        } 
                        $stats['upserted'] += count($toInsert); 
                    }
                    if (!empty($toUpdate)) {
                        $stats['upserted'] += static::batchUpdate(FelActivity::class, $toUpdate, ['descripcion', 'tipoActividad', 'updated_at']);
                    }

                } elseif ($type === TypeParametrics::ACTIVIDADES_DOCUMENTO_SECTOR) {
                    $existing = FelActivityDocumentSector::where('company_id', $company_id)
                        ->select('id', 'codigoDocumentoSector', 'codigoActividad', 'actividad', 'documentoSector', 'tipoDocumentoSector', 'updated_at')
                        ->get()
                        ->keyBy(function($i) { return (string)$i->codigoDocumentoSector . '_' . (string)$i->codigoActividad; });
                    $toInsert = []; $toUpdate = []; $toDelete = [];
                    $incomingKeys = [];
                    foreach ($data as $d) {
                        $key = (string)$d['codigo'] . '_' . (string)$d['codigoActividad'];
                        $incomingKeys[$key] = true;
                        if (isset($d['isActive']) && $d['isActive'] == false) {
                            $toDelete[] = ['codigo' => (string)$d['codigo'], 'codigoActividad' => (string)$d['codigoActividad']];
                        } else {
                            $incomingUpdatedAt = isset($d['updated_at']) && !empty($d['updated_at']) ? Carbon::parse($d['updated_at'])->setTimezone('America/La_Paz')->toDateTimeString() : null;
                            if ($existing->has($key)) {
                                if ($existing[$key]->actividad != $d['actividad'] || $existing[$key]->documentoSector != $d['descripcion'] || $existing[$key]->tipoDocumentoSector != $d['tipoDocumentoSector'] || ($incomingUpdatedAt && $existing[$key]->updated_at != $incomingUpdatedAt)) {
                                    $toUpdate[] = [
                                        'id' => $existing[$key]->id,
                                        'actividad' => $d['actividad'],
                                        'documentoSector' => $d['descripcion'],
                                        'tipoDocumentoSector' => $d['tipoDocumentoSector'],
                                        'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                    ];
                                }
                            } else {
                                $toInsert[] = [
                                    'company_id' => $company_id, 
                                    'codigoDocumentoSector' => (string)$d['codigo'], 
                                    'codigoActividad' => (string)$d['codigoActividad'],
                                    'actividad' => $d['actividad'], 
                                    'documentoSector' => $d['descripcion'], 
                                    'tipoDocumentoSector' => $d['tipoDocumentoSector'],
                                    'created_at' => Carbon::now('America/La_Paz')->toDateTimeString(),
                                    'updated_at' => $incomingUpdatedAt ?: Carbon::now('America/La_Paz')->toDateTimeString()
                                ];
                            }
                        }
                    }

                    if ($is_full_sync && count($data) > 0) {
                        foreach ($existing as $key => $e) {
                            if (!isset($incomingKeys[$key])) {
                                $toDelete[] = ['codigo' => (string)$e->codigoDocumentoSector, 'codigoActividad' => (string)$e->codigoActividad];
                            }
                        }
                    }

                    if (!empty($toDelete)) {
                        $toDelete = array_unique($toDelete, SORT_REGULAR);
                        foreach($toDelete as $d) { 
                            FelActivityDocumentSector::where('company_id', $company_id)
                                ->where('codigoDocumentoSector', $d['codigo'])
                                ->where('codigoActividad', $d['codigoActividad'])
                                ->delete(); 
                            $stats['deleted']++; 
                        }
                    }
                    if (!empty($toInsert)) { 
                        foreach (array_chunk($toInsert, 500) as $chunk) { 
                            FelActivityDocumentSector::insert($chunk); 
                        } 
                        $stats['upserted'] += count($toInsert); 
                    }
                    if (!empty($toUpdate)) {
                        $stats['upserted'] += static::batchUpdate(FelActivityDocumentSector::class, $toUpdate, ['actividad', 'documentoSector', 'tipoDocumentoSector', 'updated_at']);
                    }

                } else {
                    // Fallback for smaller parametrics
                    $incomingKeys = [];
                    foreach ($data as $item) {
                        $key = '';
                        if ($type === TypeParametrics::TIPOS_DOCUMENTO_SECTOR) {
                            $key = $item['codigoDocumentSector'] . '_' . $item['codigoSucursal'];
                        } else {
                            $key = $item['codigo'];
                        }
                        $incomingKeys[$key] = true;

                        $result = static::createOrUpdate($type, $item, $company_id);
                        if (isset($result['action'])) {
                            if ($result['action'] == 'deleted') { $stats['deleted']++; } else { $stats['upserted']++; }
                        }
                        if (isset($result['unlinked'])) { $stats['unlinked'] += $result['unlinked']; }
                    }

                    if ($is_full_sync && count($data) > 0) {
                        $existing = [];
                        switch ($type) {
                            case TypeParametrics::MOTIVO_ANULACION: $existing = RevocationReason::get(); break;
                            case TypeParametrics::PAISES: $existing = Country::get(); break;
                            case TypeParametrics::TIPOS_DOCUMENTO_IDENTIDAD: $existing = IdentityDocumentType::get(); break;
                            case TypeParametrics::METODOS_DE_PAGO: $existing = PaymentMethod::get(); break;
                            case TypeParametrics::MONEDAS: $existing = Currency::get(); break;
                            case TypeParametrics::UNIDADES: $existing = Unit::get(); break;
                            case TypeParametrics::TIPOS_HABITACION: $existing = FelRoomType::get(); break;
                            case TypeParametrics::TIPOS_DOCUMENTO_SECTOR: $existing = SectorDocumentTypes::where('company_id', $company_id)->get(); break;
                        }

                        foreach ($existing as $e) {
                            $key = '';
                            $itemData = ['isActive' => false];
                            if ($type === TypeParametrics::TIPOS_DOCUMENTO_SECTOR) {
                                $key = $e->codigo . '_' . $e->codigoSucursal;
                                $itemData['codigoDocumentSector'] = $e->codigo;
                                $itemData['codigoSucursal'] = $e->codigoSucursal;
                            } else {
                                $key = $e->codigo;
                                $itemData['codigo'] = $e->codigo;
                            }

                            if (!isset($incomingKeys[$key])) {
                                $result = static::createOrUpdate($type, $itemData, $company_id);
                                if (isset($result['action']) && $result['action'] == 'deleted') {
                                    $stats['deleted']++;
                                }
                                if (isset($result['unlinked'])) {
                                    $stats['unlinked'] += $result['unlinked'];
                                }
                            }
                        }
                    }
                }
            });
        } catch (\Exception $ex) {
            \Log::error("Error to save parametric [$type]: " . $ex->getMessage());
        }
        
        \EmizorIpx\ClientFel\Models\BitacoraLog::register(
            'INFO', 
            'SYNC_PARAMETRICS', 
            "Empresa [$company_id] | Paramétricas $type procesadas en Batch. Agregadas/Actualizadas: {$stats['upserted']}. Eliminadas: {$stats['deleted']}. Productos desvinculados: {$stats['unlinked']}."
        );
    }
}