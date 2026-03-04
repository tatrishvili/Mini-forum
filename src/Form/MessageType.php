<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Message;
use App\Entity\Tags;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MessageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('message')
            ->add('datePosted')
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id', // you can use 'username' if you have that field
                'placeholder' => 'Choose a user',
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'titre', // <-- corrected
                'placeholder' => 'Choose a category',
            ])
            ->add('tags', EntityType::class, [
                'class' => Tags::class,
                'choice_label' => 'name', // make sure your Tags entity has a 'name' property
                'multiple' => true,
                'expanded' => true, // optional: shows checkboxes instead of multi-select
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Message::class,
        ]);
    }
}
