<?php

namespace App\Entity;

use App\Repository\BookingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
class Booking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $customerName = null;

    #[ORM\Column(length: 255)]
    private ?string $movieTitle = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $showtime = null;

    #[ORM\Column]
    private ?int $seats = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $status = null;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: true)]
    private ?\App\Entity\Customer $customer = null;

    // ───────── Getters & Setters ─────────

    public function getId(): ?int { return $this->id; }
    public function getCustomerName(): ?string { return $this->customerName; }
    public function setCustomerName(string $customerName): static { $this->customerName = $customerName; return $this; }
    public function getMovieTitle(): ?string { return $this->movieTitle; }
    public function setMovieTitle(string $movieTitle): static { $this->movieTitle = $movieTitle; return $this; }
    public function getShowtime(): ?\DateTimeInterface { return $this->showtime; }
    public function setShowtime(\DateTimeInterface $showtime): static { $this->showtime = $showtime; return $this; }
    public function getSeats(): ?int { return $this->seats; }
    public function setSeats(int $seats): static { $this->seats = $seats; return $this; }
    public function getStatus(): ?string { return $this->status; }
    public function setStatus(?string $status): static { $this->status = $status; return $this; }
    public function getCustomer(): ?\App\Entity\Customer { return $this->customer; }
    public function setCustomer(?\App\Entity\Customer $customer): static { $this->customer = $customer; return $this; }
}
