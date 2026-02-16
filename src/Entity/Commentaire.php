<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\CommentaireRepository;

#[ORM\Entity(repositoryClass: CommentaireRepository::class)]
#[ORM\Table(name: 'commentaire')]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le contenu du commentaire ne peut pas être vide.')]
    #[Assert\Length(
        min: 3,
        max: 5000,
        minMessage: 'Le commentaire doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le commentaire ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $date_commentaire = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $heure_commentaire = null;

    /** Relation Commentaire N -> 1 Poste (chaque commentaire appartient à un post) */
    #[ORM\ManyToOne(targetEntity: Poste::class, inversedBy: 'commentaires')]
    #[ORM\JoinColumn(name: 'id_poste', referencedColumnName: 'id', nullable: false)]
    private ?Poste $poste = null;

    /** Auteur du commentaire (n'importe quel utilisateur connecté) */
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'id_auteur', referencedColumnName: 'id', nullable: false)]
    private ?User $auteur = null;

    #[ORM\Column(type: Types::STRING, length: 50)]
    #[Assert\Choice(choices: [Etats::ACTIF, Etats::MODERE, Etats::FERME, Etats::SUPPRIME], message: "Le statut choisi n'est pas valide.")]
    private ?string $statut = null;

    public function __construct()
    {
        $this->date_commentaire = new \DateTime();
        $this->heure_commentaire = new \DateTime();
        $this->statut = Etats::ACTIF;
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

    public function getDateCommentaire(): ?\DateTimeInterface
    {
        return $this->date_commentaire;
    }

    public function setDateCommentaire(\DateTimeInterface $date_commentaire): self
    {
        $this->date_commentaire = $date_commentaire;
        return $this;
    }

    public function getHeureCommentaire(): ?\DateTimeInterface
    {
        return $this->heure_commentaire;
    }

    public function setHeureCommentaire(\DateTimeInterface $heure_commentaire): self
    {
        $this->heure_commentaire = $heure_commentaire;
        return $this;
    }

    public function getPoste(): ?Poste
    {
        return $this->poste;
    }

    public function setPoste(?Poste $poste): self
    {
        $this->poste = $poste;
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

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    // Méthodes métier selon le diagramme UML
    public function Publier(): self
    {
        $this->statut = Etats::ACTIF;
        $this->date_commentaire = new \DateTime();
        $this->heure_commentaire = new \DateTime();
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
}
