<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
    ->add('email', EmailType::class, [
        'label' => 'Email Address',
    ])
    ->add('roles', ChoiceType::class, [
        'label' => 'Role',
        'choices' => [
            'Admin' => 'ROLE_ADMIN',
            'Staff' => 'ROLE_STAFF',
        ],
        'expanded' => true,   
        'multiple' => true,   
        'row_attr' => ['class' => 'role-checkboxes'],
    ])
    ->add('password', PasswordType::class, [
        'label' => 'Password',
        'mapped' => false,
        'required' => true,
    ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
