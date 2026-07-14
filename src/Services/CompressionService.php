<?php
namespace Services;

use Entities\Utilisateur;
use Entities\Convocation;
use Entities\MessagePrive;
use Repositories\ConvocationRepository;
use Repositories\UtilisateurRepository;
use Repositories\MessageRepository;

class ConvocationService
{
    private ConvocationRepository $convocationRepository;
    private UtilisateurRepository $utilisateurRepository;
    private MessageRepository $messageRepository;

    public function __construct()
    {
        $this->convocationRepository = new ConvocationRepository();
        $this->utilisateurRepository = new UtilisateurRepository();
        $this->messageRepository     = new MessageRepository();
    }

    public function envoyerConvocation(
        Utilisateur $expediteur,
        string $objet,
        \DateTime $dateReunion,
        string $lieu,
        ?string $message
    ): void {
        $role = $expediteur->getRole();

        if ($role !== 'doyen' && $role !== 'vice_doyen') {
            throw new \RuntimeException("Seul le Doyen ou le Vice-Doyen peut envoyer une convocation.");
        }

        $convocation = new Convocation(
            null,
            $expediteur,
            $objet,
            $dateReunion,
            $lieu,
            $message,
            new \DateTime()
        );
        $this->convocationRepository->sauvegarder($convocation);

        $destinataires = $this->utilisateurRepository->trouverParRoles(['enseignant', 'assistant']);

        $contenuBase  = "CONVOCATION DE REUNION\n\n";
        $contenuBase .= "Objet : " . $objet . "\n";
        $contenuBase .= "Date et heure : " . $dateReunion->format('d/m/Y H:i') . "\n";
        $contenuBase .= "Lieu / lien : " . $lieu . "\n\n";
        if ($message) {
            $contenuBase .= "Message :\n" . $message . "\n";
        }

        foreach ($destinataires as $destinataire) {

            if (!$destinataire instanceof Utilisateur) {
                continue;
            }

            $msg = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenuBase,
                new \DateTime()
            );

            $this->messageRepository->sauvegarder($msg, false);
        }
    }

    public function listerConvocationsParExpediteur(Utilisateur $expediteur): array
    {
        return $this->convocationRepository->trouverParExpediteur($expediteur->getId());
    }
}