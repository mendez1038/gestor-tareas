<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: "task", indexes: [new ORM\Index(name: "fk_task_user", columns: ["user_id"])])]
#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    private $title;

    #[ORM\Column(type: "text", nullable: true)]
    private $content;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
    private $priority;

    #[ORM\Column(type: "integer", nullable: true)]
    private $hours;

    #[ORM\Column(type: "datetime", nullable: true)]
    private $createdAt;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
    private $status;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "tasks")]
    #[ORM\JoinColumn(name: "user_id", referencedColumnName: "id", nullable: false)]
    private $user;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function setTitle($title): self
    {
        $this->title = $title;
        return $this;
    }
    public function getContent()
    {
        return $this->content;
    }
    public function setContent($content): self
    {
        $this->content = $content;
        return $this;
    }
    public function getPriority()
    {
        return $this->priority;
    }
    public function setPriority($priority): self
    {
        $this->priority = $priority;
        return $this;
    }
    public function getHours()
    {
        return $this->hours;
    }
    public function setHours($hours): self
    {
        $this->hours = $hours;
        return $this;
    }
    public function getCreatedAt()
    {
        return $this->createdAt;
    }
    public function setCreatedAt($createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
    public function getUser(): ?User
    {
        return $this->user;
    }
    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status): self
    {
        $this->status = $status;
        return $this;
    }
}
