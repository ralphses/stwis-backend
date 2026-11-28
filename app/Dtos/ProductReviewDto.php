<?php

namespace App\Dtos;

class ProductReviewDto
{
    private string $reference;
    private int $rating;
    private string $comment;
    private string $name;
    private string $email;
    private ProductDto $product;

    public function __construct(string $reference, int $rating, string $comment, string $name, string $email, ProductDto $product)
    {
        $this->reference = $reference;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->name = $name;
        $this->email = $email;
        $this->product = $product;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getComment(): string
    {
        return $this->comment;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getProduct(): ProductDto
    {
        return $this->product;
    }

    public function getReference(): string
    {
        return $this->reference;
    }


}
