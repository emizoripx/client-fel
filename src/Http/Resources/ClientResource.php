<?php

namespace EmizorIpx\ClientFel\Http\Resources;

use App\Utils\Traits\MakesHash;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    use MakesHash;

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            "id" => $this->id,
            "id_origin" => $this->encodePrimaryKey($this->id_origin),
            "company_id" => $this->company_id,
            "type_document_id" => (string) $this->type_document_id,
            "document_number" => $this->document_number,
            "complement" => $this->complement,
            "codigoExcepcion" => $this->codigoExcepcion,
            "business_name" => $this->business_name,
        ];

        if ($request->get('slim_fel') !== 'true') {
            $data["deleted_at"] = $this->deleted_at;
            $data["created_at"] = $this->created_at;
            $data["updated_at"] = $this->updated_at;
        }

        return $data;
    }
}
