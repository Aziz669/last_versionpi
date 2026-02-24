<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\PosteRepository;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: PosteRepository::class)]
#[ORM\Table(name: 'poste')]
#[Vich\Uploadable]
class Poste
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le contenu du poste ne peut pas être vide.')]
    #[Assert\Length(
        min: 10,
        max: 50000,
        minMessage: 'Le contenu doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le contenu ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $datePublication = null;

    #[ORM\Column(type: Types::STRING, length: 255)]
    #[Assert\NotBlank(message: 'Le titre du poste ne peut pas être vide.')]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: 'Le titre doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $titrePoste = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datecreation = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $heurecreation = null;

    #[ORM\Column(type: Types::STRING, length: 50)]
    #[Assert\NotBlank(message: "Le statut est obligatoire.")]
    #[Assert\Choice(choices: [Etats::ACTIF, Etats::MODERE, Etats::FERME, Etats::SUPPRIME], message: "Le statut choisi n'est pas valide.")]
    private ?string $statut = null;

    #[ORM\Column(type: Types::STRING, length: 50, nullable: true)]
    #[Assert\Choice(choices: ['Offre', 'Programme', 'Actualité', 'Cours', 'Conseil', 'Autre'], message: "La catégorie choisie n'est pas valide.")]
    private ?string $categorie = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $auteur = null;

    #[Vich\UploadableField(mapping: 'poste_image', fileNameProperty: 'imageName')]
    private ?File $imageFile = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $imageName = null;

    /** Relation Poste 1 -> N Commentaire (un post reçoit plusieurs commentaires) */
    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'poste', orphanRemoval: true)]
    private Collection $commentaires;

    #[ORM\OneToMany(targetEntity: PostLike::class, mappedBy: 'poste', orphanRemoval: true)]
    private Collection $likes;

    #[ORM\OneToMany(targetEntity: Favori::class, mappedBy: 'poste', orphanRemoval: true)]
    private Collection $favoris;

    public function __construct()
    {
        $this->datePublication = new \DateTime();
        $this->datecreation = new \DateTime();
        $this->heurecreation = new \DateTime();
        $this->statut = Etats::ACTIF;
        $this->categorie = \App\Entity\Categorie::ACTUALITE;
        $this->commentaires = new ArrayCollection();
        $this->likes = new ArrayCollection();
        $this->favoris = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): self
    {
        $this->contenu = $contenu;
        return $this;
    }

    public function getDatePublication(): ?\DateTimeInterface
    {
        return $this->datePublication;
    }

    public function setDatePublication(\DateTimeInterface $datePublication): self
    {
        $this->datePublication = $datePublication;
        return $this;
    }

    public function getTitrePoste(): ?string
    {
        return $this->titrePoste;
    }

    public function setTitrePoste(string $titrePoste): self
    {
        $this->titrePoste = $titrePoste;
        return $this;
    }

    public function getDatecreation(): ?\DateTimeInterface
    {
        return $this->datecreation;
    }

    public function setDatecreation(\DateTimeInterface $datecreation): self
    {
        $this->datecreation = $datecreation;
        return $this;
    }

    public function getHeurecreation(): ?\DateTimeInterface
    {
        return $this->heurecreation;
    }

    public function setHeurecreation(\DateTimeInterface $heurecreation): self
    {
        $this->heurecreation = $heurecreation;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(?string $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getAuteur(): ?User
    {
        return $this->auteur;
    }

    public function setAuteur(?User $auteur): self
    {
        $this->auteur = $auteur;
        return $this;
    }

    public function setImageFile(?File $imageFile = null): self
    {
        $this->imageFile = $imageFile;
        return $this;
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageName(?string $imageName): self
    {
        $this->imageName = $imageName;
        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): self
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setPoste($this);
        }
        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): self
    {
        if ($this->commentaires->removeElement($commentaire)) {
            if ($commentaire->getPoste() === $this) {
                $commentaire->setPoste(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, PostLike>
     */
    public function getLikes(): Collection
    {
        return $this->likes;
    }

    public function addLike(PostLike $like): self
    {
        if (!$this->likes->contains($like)) {
            $this->likes->add($like);
            $like->setPoste($this);
        }
        return $this;
    }

    public function removeLike(PostLike $like): self
    {
        if ($this->likes->removeElement($like)) {
            if ($like->getPoste() === $this) {
                $like->setPoste(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Favori>
     */
    public function getFavoris(): Collection
    {
        return $this->favoris;
    }

    public function addFavori(Favori $favori): self
    {
        if (!$this->favoris->contains($favori)) {
            $this->favoris->add($favori);
            $favori->setPoste($this);
        }
        return $this;
    }

    public function removeFavori(Favori $favori): self
    {
        if ($this->favoris->removeElement($favori)) {
            if ($favori->getPoste() === $this) {
                $favori->setPoste(null);
            }
        }
        return $this;
    }

    // Méthodes métier selon le diagramme UML
    public function Publier(): self
    {
        $this->statut = Etats::ACTIF;
        $this->datePublication = new \DateTime();
        return $this;
    }

    public function Modifier(): self
    {
        // La modification peut être effectuée via les setters
        return $this;
    }

    public function Supprimer(): self
    {
        $this->statut = Etats::SUPPRIME;
        return $this;
    }

    public function getLikesCount(): int
    {
        return $this->likes->filter(fn(PostLike $like) => $like->isLike())->count();
    }

    public function getDislikesCount(): int
    {
        return $this->likes->filter(fn(PostLike $like) => !$like->isLike())->count();
    }
}
