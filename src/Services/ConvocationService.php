<?php
namespace Services;

use Repositories\ConvocationRepository;

class ConvocationService
{
    private ConvocationRepository $convocationRepository;

    public function __construct()
    {
        $this->convocationRepository = new ConvocationRepository();
    }

    /**
     * Récupère toutes les convocations envoyées par un utilisateur (doyen/vice_doyen).
     *
     * @param int $expediteurId
     * @return \Entities\Convocation[]
     */
    public function listerConvocationsParExpediteur(int $expediteurId): array
    {
        return $this->convocationRepository->trouverParExpediteur($expediteurId);
    }
}