<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\models;

class Job extends BaseModel
{

    public array $locations = [];

    public array $categories = [];

    public ?string $description = null;

    public ?string $applyLink = null;

    public function getLink(): string
    {
        return home_url('/gt-jobs/'.$this->id);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'locations' => $this->locations,
            'link' => $this->getLink(),
            'applyLink' => $this->applyLink,
            'categories' => $this->categories,
            'description' => wp_strip_all_tags($this->description)
        ];
    }
}
