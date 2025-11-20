<?php
/**
 * Created by tpay.com.
 */

namespace tpayLibs\src\Translations;

class French
{
    public $translations = [

        // GLOBALS
        'fee_info' => 'Frais pour l’utilisation de cette méthode de paiement : ',
        'pay' => 'Payer avec Tpay',
        'merchant_info' => 'Informations sur le commerçant',
        'amount' => 'Montant',
        'name' => 'Nom et prénom',
        'address' => 'Rue',
        'city' => 'Ville',
        'zip' => 'Code postal',
        'country' => 'Pays',
        'phone' => 'Numéro de téléphone',
        'email' => 'Adresse e-mail',
        'order' => 'Commande',

        // BLIK
        'blik_code_error' => 'Le code BLIK doit contenir 6 chiffres !',
        'blik_info' => 'Saisissez le code BLIK à 6 chiffres et appuyez sur « Payer » pour valider le paiement.',
        'blik_info2' => 'Si vous souhaitez payer avec la méthode standard, laissez ce champ vide.',
        'blik_accept' => 'En utilisant cette méthode, vous confirmez accepter les',
        'codeInputText' => 'Code BLIK',

        // BANK SELECTION
        'cards_and_transfers' => 'Cartes bancaires et virements',
        'other_methods' => 'Autres méthodes',
        'accept' => 'J’accepte les',
        'regulations_url' => 'conditions',
        'regulations' => 'du service Tpay',
        'acceptance_is_required' => 'L’acceptation des conditions est requise avant le paiement',

        // CARD
        'card_number' => 'Numéro de carte',
        'expiration_date' => 'Date d’expiration',
        'signature' => 'Pour MasterCard, Visa ou Discover, il s’agit des trois derniers chiffres situés dans la zone de signature au dos de votre carte.',
        'name_on_card' => 'Nom figurant sur la carte',
        'name_surname' => 'Nom et prénom',
        'save_card' => 'Enregistrer ma carte',
        'save_card_info' => 'Permettez à Tpay d’enregistrer votre carte pour faciliter vos futurs paiements. Les données sont stockées sur un serveur sécurisé Tpay.',
        'processing' => 'Traitement des données, veuillez patienter…',
        'debit' => 'Veuillez débiter mon compte',
        'not_supported_card' => 'Désolé, votre carte n’est actuellement pas prise en charge. Veuillez essayer une autre carte ou méthode de paiement.',
        'not_valid_card' => 'Désolé, le numéro de votre carte est invalide. Veuillez saisir un numéro valide.',
        'saved_card_label' => 'Payer avec une carte enregistrée ',
        'new_card_label' => 'Payer avec une nouvelle carte',
        'pay_card_label' => 'Payer par carte',
        'payment_label' => 'Paiement par virement',
    ];
}
