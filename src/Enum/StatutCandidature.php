<?php

namespace App\Enum;

enum StatutCandidature: string
{
    case Envoyee = 'envoyee';
    case Entretien = 'entretien';
    case Offre = 'offre';
    case Refus = 'refus';
    case SansReponse = 'sans_reponse';
}