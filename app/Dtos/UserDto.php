<?php

namespace App\Dtos;


class UserDto
{

    private string $name;
    private ?string $email;
    private ?string $phone;
    private string $role;
    private int $id;
    private string $status;

    /**
     * @param string $name
     * @param ?string $email
     * @param ?string $phone
     * @param string $role
     * @param int $id
     * @param string $status
     */
    public function __construct(string $name, ?string $email, ?string $phone, string $role, int $id, string $status)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->role = $role;
        $this->id = $id;
        $this->status = $status;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return ?string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @return ?string
     */
    public function getPhone(): ?string
    {
        return $this->phone;
    }

    /**
     * @return string
     */
    public function getRole(): string
    {
        return $this->role;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
}



