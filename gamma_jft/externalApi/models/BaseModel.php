<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\models;

use JsonSerializable;

abstract class BaseModel implements JsonSerializable
{

    protected string|int $id;

    public ?string $title = null;

    public function __construct(array $data = [])
    {
        foreach ($data as $name => $value) {
            if(property_exists($this, $name)){
                $this->{$name} = $value;
            }
        }

    }

    public function getId(): string|int
    {
        return $this->id;
    }

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }

}
