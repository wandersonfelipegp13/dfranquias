<?php

namespace App\Form;

use App\Entity\Cow;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CowType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código',
            ])
            ->add('weeklyMilkLiters', NumberType::class, [
                'label' => 'Produção Semanal de Leite (em Litros)'
            ])
            ->add('weight', NumberType::class, [
                'label' => 'Peso (em Kilos)'
            ])
            ->add('feed', NumberType::class, [
                'label' => 'Consumo Semanal de Ração (em Kilos)'
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Data de Nascimento'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cow::class,
        ]);
    }
}
