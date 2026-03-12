<?php

namespace App\Entity;

use App\Model\Manager\BotRequestHandlerInterface;
use App\Model\Model\EntityInterface;
use App\Repository\CompanyRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\IdGenerator\UuidV4Generator;

/**
 * @ORM\HasLifecycleCallbacks
 * @ORM\Entity(repositoryClass=CompanyRepository::class)
 */
class Company implements EntityInterface
{
    const STATUS_OFF = 0;
    const STATUS_ON = 1;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class=UuidV4Generator::class)
     * @ORM\Column(type="guid")
     * @Serializer\Groups({"company", "company_id"})
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="companies")
     * @ORM\JoinColumn(nullable=false)
     * @Serializer\Groups({"company_user"})
     */
    protected $user;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $email;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $logo;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $addressLink;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $description;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company"})
     */
    protected $photos;

    /**
     * @ORM\Column(type="smallint")
     * @Serializer\Groups({"company"})
     */
    protected $status = self::STATUS_ON;

    /**
     * @ORM\OneToMany(targetEntity=Schedule::class, mappedBy="company", orphanRemoval=true)
     * @Serializer\Groups({"company_schedules"})
     */
    protected $schedules;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company", "company_name"})
     */
    protected $name;

    /**
     * @ORM\Column(type="datetime")
     * @Serializer\Groups({"company_created"})
     */
    protected ?DateTime $createdAt = null;

    /**
     * @ORM\Column(type="datetime")
     * @Serializer\Groups({"company_updated"})
     */
    protected ?DateTime $updatedAt = null;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Serializer\Groups({"company_access_token"})
     */
    protected $accessToken;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    protected $timezoneoffset;

    /**
     * @ORM\Column(type="string", length=255, nullable=true, unique=true)
     * @Serializer\Groups({"company", "company_slug"})
     */
    protected $slug;

    public function __construct()
    {
        $this->schedules = new ArrayCollection();
        $this->generateAccessToken();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?UserInterface $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getAddressLink(): ?string
    {
        return $this->addressLink;
    }

    public function setAddressLink(?string $addressLink): self
    {
        $this->addressLink = $addressLink;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getPhotos(): ?string
    {
        return $this->photos;
    }

    public function setPhotos(?string $photos): self
    {
        $this->photos = $photos;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @return Collection|Schedule[]
     */
    public function getSchedules(): Collection
    {
        return $this->schedules;
    }

    public function addSchedule(Schedule $schedule): self
    {
        if (!$this->schedules->contains($schedule)) {
            $this->schedules[] = $schedule;
            $schedule->setCompany($this);
        }

        return $this;
    }

    public function removeSchedule(Schedule $schedule): self
    {
        if ($this->schedules->removeElement($schedule)) {
            // set the owning side to null (unless already changed)
            if ($schedule->getCompany() === $this) {
                $schedule->setCompany(null);
            }
        }

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return DateTime|null
     */
    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param DateTime|null $createdAt
     *
     * @return Company
     */
    public function setCreatedAt(?DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return DateTime|null
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param DateTime|null $updatedAt
     *
     * @return Company
     */
    public function setUpdatedAt(?DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * @ORM\PrePersist
     * @ORM\PreUpdate
     */
    public function updatedTimestamps(): void
    {
        $this->setUpdatedAt(new DateTime('now'));
        if (null === $this->getCreatedAt()) {
            $this->setCreatedAt(new DateTime('now'));
        }
    }

    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    public function generateAccessToken(): self
    {
        $this->accessToken =
            BotRequestHandlerInterface::ACTION_COMPANY.
            BotRequestHandlerInterface::MESSAGE_PAYLOAD_DELIMITER.
            md5(random_int(100000, 999999));

        return $this;
    }

    public function getTimezoneoffset(): ?int
    {
        return $this->timezoneoffset;
    }

    public function setTimezoneoffset(?int $timezoneoffset): self
    {
        $this->timezoneoffset = $timezoneoffset;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }
}
