<?php

namespace App\Form;

use App\Entity\Candidature;
use App\Entity\Entreprise;
use App\Enum\StatutCandidature;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EnumType;

class CandidatureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('poste')
            ->add('lienOffre')
            ->add('dateEnvoi', null, [
                'widget' => 'single_text'
            ])
            ->add('statut', EnumType::class, ['class' => StatutCandidature::class])
            ->add('notes')
            ->add('dateRelance', null, [
                'widget' => 'single_text'
            ])
            ->add('entreprise', EntityType::class, [
                'class' => Entreprise::class,
                'choice_label' => 'nom',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Candidature::class,
        ]);
    }
}
