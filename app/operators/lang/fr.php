<?php
/*
 *********************************************************************************************************
 * daloRADIUS - RADIUS Web Platform
 * Copyright (C) 2007 - Liran Tal <liran@lirantal.com> All Rights Reserved.
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place - Suite 330, Boston, MA  02111-1307, USA.
 *
 *********************************************************************************************************
 *
 * Description:    French language file
 *
 * Authors:        Filippo Lauria <filippo.lauria@iit.cnr.it>
 *                 Aldo Piantoni
 *
 *********************************************************************************************************
 */

// prevent this file to be directly accessed
if (strpos($_SERVER['PHP_SELF'], '/lang/fr.php') !== false) {
    header("Location: ../index.php");
    exit;
}


/* **********************************************************************************
 * General strings
 ***********************************************************************************/

$l['all']['daloRADIUS'] = sprintf("daloRADIUS %s", $configValues['DALORADIUS_VERSION']);
$l['all']['daloRADIUSVersion'] = sprintf("version %s ", $configValues['DALORADIUS_VERSION']);
$l['all']['copyright1'] = 'Gestion, rapports, comptabilité et facturation RADIUS par <a target="_blank" href="https://github.com/lirantal/daloradius">Liran Tal</a>';
$l['all']['copyright2'] = 'daloRADIUS - Copyright &copy; 2007-' . date('Y') . <<<EOF
 <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-content="Follow @filippolauria on GitHub">
  <a target="_blank" href="https://github.com/filippolauria">Filippo Lauria</a>
</span>  and <a target="_blank" href="https://github.com/lirantal/daloradius">Liran Tal</a>.
EOF;

$l['all']['ID'] = "ID";
$l['all']['PoolName'] = "Nom du pool";
$l['all']['CalledStationId'] = "CalledStationId";
$l['all']['CallingStationID'] = "CallingStationID";
$l['all']['ExpiryTime'] = "Date d'expiration";
$l['all']['PoolKey'] = "Clé du pool";

// Vendor Attributes related translation
$l['all']['Dictionary'] = "Dictionnaire";
$l['all']['VendorID'] = "ID Vendeur";
$l['all']['VendorName'] = "Nom du Vendeur";
$l['all']['VendorAttribute'] = "Attribut du Vendeur";
$l['all']['RecommendedOP'] = "Opérateur Recommandé (OP)";
$l['all']['RecommendedTable'] = "Table Recommandée";
$l['all']['RecommendedTooltip'] = "Info-bulle Recommandée";
$l['all']['RecommendedHelper'] = "Assistant Recommandé";

$l['all']['CSVData'] = "Données au format CSV";
$l['all']['GeneratePassword'] = "Générer le mot de passe";
$l['all']['GeneratedPasswords'] = "Mots de passe générés";
$l['all']['Yes'] = "oui";
$l['all']['No'] = "non";

$l['all']['CPU'] = "CPU";

// radius related text
$l['all']['RADIUSDictionaryPath'] = "Chemin du Dictionnaire RADIUS";

$l['all']['DashboardSecretKey'] = "Clé Secrète du Tableau de Bord";
$l['all']['DashboardDebug'] = "Débogage";
$l['all']['DashboardDelaySoft'] = "Temps en minutes pour considérer une limite de délai 'souple'";
$l['all']['DashboardDelayHard'] = "Temps en minutes pour considérer une limite de délai 'stricte'";

$l['all']['SendWelcomeNotification'] = "Envoyer une Notification de Bienvenue";
$l['all']['SMTPServerAddress'] = "Adresse du Serveur SMTP";
$l['all']['SMTPServerPort'] = "Port du Serveur SMTP";
$l['all']['SMTPServerFromEmail'] = "Adresse E-mail de l'Expéditeur";

$l['all']['customAttributes'] = "Attributs Personnalisés";

$l['all']['UserType'] = "Type d'Utilisateur";

$l['all']['BatchName'] = "Nom du Lot (Batch)";
$l['all']['BatchStatus'] = "Statut du Lot";

$l['all']['Users'] = "Utilisateurs";

$l['all']['Compare'] = "Comparer";
$l['all']['Never'] = "Jamais";

$l['all']['Section'] = "Section";
$l['all']['Item'] = "Élément";

$l['all']['Megabytes'] = "Mégaoctets (Mo)";
$l['all']['Gigabytes'] = "Gigaoctets (Go)";

$l['all']['Daily'] = "Quotidien";
$l['all']['Weekly'] = "Hebdomadaire";
$l['all']['Monthly'] = "Mensuel";
$l['all']['Yearly'] = "Annuel";

$l['all']['Month'] = "Mois";

$l['all']['RemoveRadacctRecords'] = "Supprimer les Journaux de Connexion (Accounting)";

$l['all']['CleanupSessions'] = "Nettoyer les sessions antérieures à";
$l['all']['DeleteSessions'] = "Supprimer les sessions antérieures à";

$l['all']['StartingDate'] = "Date de Début";
$l['all']['EndingDate'] = "Date de Fin";

$l['all']['Realm'] = "Royaume (Realm)";
$l['all']['RealmName'] = "Nom du Royaume";
$l['all']['RealmSecret'] = "Secret du Royaume";
$l['all']['AuthHost'] = "Hôte d'Authentification";
$l['all']['AcctHost'] = "Hôte de Comptabilité (Accounting)";
$l['all']['Ldflag'] = "ldflag";
$l['all']['Nostrip'] = "nostrip";
$l['all']['Notrealm'] = "notrealm";
$l['all']['Hints'] = "indices (hints)";

$l['all']['Proxy'] = "Proxy";
$l['all']['ProxyName'] = "Nom du Proxy";
$l['all']['ProxySecret'] = "Secret du Proxy";
$l['all']['DeadTime'] = "Temps de Mort (Dead Time)";
$l['all']['RetryDelay'] = "Délai de Réessai";
$l['all']['RetryCount'] = "Nombre de Réessais";
$l['all']['DefaultFallback'] = "Secours par Défaut (Fallback)";

$l['all']['Firmware'] = "Firmware (Microprogramme)";
$l['all']['NASMAC'] = "Adresse MAC du NAS";

$l['all']['WanIface'] = "Interface WAN";
$l['all']['WanMAC'] = "Adresse MAC WAN";
$l['all']['WanIP'] = "Adresse IP WAN";
$l['all']['WanGateway'] = "Passerelle WAN";

$l['all']['LanIface'] = "Interface LAN";
$l['all']['LanMAC'] = "Adresse MAC LAN";
$l['all']['LanIP'] = "Adresse IP LAN";

$l['all']['WifiIface'] = "Interface Wi-Fi";
$l['all']['WifiMAC'] = "Adresse MAC Wi-Fi";
$l['all']['WifiIP'] = "Adresse IP Wi-Fi";

$l['all']['WifiSSID'] = "SSID Wi-Fi";
$l['all']['WifiKey'] = "Clé Wi-Fi";
$l['all']['WifiChannel'] = "Canal Wi-Fi";

$l['all']['CheckinTime'] = "Dernière Connexion Signalée";

$l['all']['FramedIPAddress'] = "Framed-IP-Address";
$l['all']['SimultaneousUse'] = "Simultaneous-Use (Sessions simultanées)";
$l['all']['HgID'] = "ID du Huntgroup (HG)";
$l['all']['Hg'] = "Huntgroup (HG)";
$l['all']['HgIPHost'] = "IP/Hôte du Huntgroup";
$l['all']['HgGroupName'] = "Nom de Groupe du Huntgroup";
$l['all']['HgPortId'] = "ID de Port du Huntgroup";
$l['all']['NasID'] = "ID du NAS";
$l['all']['Nas'] = "NAS";
$l['all']['NasIPHost'] = "IP/Hôte du NAS";
$l['all']['NasShortname'] = "Nom court du NAS";
$l['all']['NasType'] = "Type de NAS";
$l['all']['NasPorts'] = "Ports du NAS";
$l['all']['NasSecret'] = "Secret du NAS";
$l['all']['NasVirtualServer'] = "Serveur Virtuel du NAS";
$l['all']['NasCommunity'] = "Communauté du NAS";
$l['all']['NasDescription'] = "Description du NAS";
$l['all']['PacketType'] = "Type de Paquet";
$l['all']['HotSpot'] = "HotSpot";
$l['all']['HotSpots'] = "HotSpots";
$l['all']['HotSpotName'] = "Nom du Hotspot";
$l['all']['Name'] = "Nom";
$l['all']['Username'] = "Nom d'utilisateur";
$l['all']['Password'] = "Mot de passe";
$l['all']['AuthenticationSource'] = "Source d'authentification";
$l['all']['ExternalIdentity'] = "Identité externe";
$l['all']['AuthenticationProvider'] = "Fournisseur d'authentification";
$l['all']['LocalDatabase'] = "Base de données locale";
$l['all']['Local'] = "Local";
$l['all']['LDAP'] = "LDAP";
$l['all']['OpenIDConnect'] = "OpenID Connect (SSO)";
$l['all']['Linked'] = "Lié";
$l['all']['NotLinked'] = "Non lié";
$l['all']['Unknown'] = "Inconnu";
$l['all']['Location'] = "Emplacement";
$l['all']['Default'] = "par défaut";
$l['all']['PasswordType'] = "Type de mot de passe";
$l['all']['IPAddress'] = "Adresse IP";
$l['all']['Profile'] = "Profil";
$l['all']['Group'] = "Groupe";
$l['all']['Groupname'] = "Nom de groupe";
$l['all']['ProfilePriority'] = "Priorité du Profil";
$l['all']['GroupPriority'] = "Priorité du Groupe";
$l['all']['CurrentGroupname'] = "Nom de groupe actuel";
$l['all']['NewGroupname'] = "Nouveau nom de groupe";
$l['all']['Priority'] = "Priorité";
$l['all']['Attribute'] = "Attribut";
$l['all']['Operator'] = "Opérateur";
$l['all']['Value'] = "Valeur";
$l['all']['NewValue'] = "Nouvelle Valeur";
$l['all']['MaxTimeExpiration'] = "Temps Max / Expiration";
$l['all']['UsedTime'] = "Temps Utilisé";
$l['all']['Status'] = "Statut";
$l['all']['Usage'] = "Utilisation";
$l['all']['StartTime'] = "Heure de début";
$l['all']['StopTime'] = "Heure de fin";
$l['all']['TotalTime'] = "Temps Total";
$l['all']['TotalTraffic'] = "Trafic Total";
$l['all']['Bytes'] = "Octets";
$l['all']['Upload'] = "Envoi (Upload)";
$l['all']['Download'] = "Téléchargement (Download)";
$l['all']['Rollback'] = "Retour en arrière (Rollback)";
$l['all']['Termination'] = "Résiliation / Fin";
$l['all']['NASIPAddress'] = "Adresse IP du NAS";
$l['all']['NASShortName'] = "Nom court du NAS";
$l['all']['Action'] = "Action";
$l['all']['UniqueUsers'] = "Utilisateurs Uniques";
$l['all']['TotalHits'] = "Total des Tentatives (Hits)";
$l['all']['AverageTime'] = "Temps Moyen";
$l['all']['Records'] = "Enregistrements";
$l['all']['Summary'] = "Résumé";
$l['all']['Statistics'] = "Statistiques";
$l['all']['Credit'] = "Crédit";
$l['all']['Used'] = "Utilisé";
$l['all']['LeftTime'] = "Temps Restant";
$l['all']['LeftPercent'] = "% de Temps Restant";
$l['all']['TotalSessions'] = "Total des Sessions";
$l['all']['LastLoginTime'] = "Dernière Connexion";
$l['all']['TotalSessionTime'] = "Temps de Session Total";
$l['all']['RateName'] = "Nom du Tarif";
$l['all']['RateType'] = "Type de Tarif";
$l['all']['RateCost'] = "Coût du Tarif";
$l['all']['Billed'] = "Facturé";
$l['all']['TotalUsers'] = "Total des Utilisateurs";
$l['all']['ActiveUsers'] = "Utilisateurs Actifs";
$l['all']['TotalBilled'] = "Total Facturé";
$l['all']['TotalPayed'] = "Total Payé";
$l['all']['Balance'] = "Solde";
$l['all']['Type'] = "Type";
$l['all']['CardBank'] = "Banque de Cartes";
$l['all']['MACAddress'] = "Adresse MAC";
$l['all']['Geocode'] = "Géocode";
$l['all']['PINCode'] = "Code PIN";
$l['all']['CreationDate'] = "Date de création";
$l['all']['CreationBy'] = "Créé par";
$l['all']['UpdateDate'] = "Date de mise à jour";
$l['all']['UpdateBy'] = "Mis à jour par";

$l['all']['Discount'] = "Remise / Réduction";
$l['all']['BillAmount'] = "Montant Facturé";
$l['all']['BillAction'] = "Action de Facturation";
$l['all']['BillPerformer'] = "Auteur de la Facturation";
$l['all']['BillReason'] = "Motif de la Facturation";
$l['all']['Lead'] = "Prospect (Lead)";
$l['all']['Coupon'] = "Coupon / Code Promo";
$l['all']['OrderTaker'] = "Preneur de Commande";
$l['all']['BillStatus'] = "Statut de la Facture";
$l['all']['LastBill'] = "Dernière Facture";
$l['all']['NextBill'] = "Prochaine Facture";
$l['all']['BillDue'] = "Échéance de la Facture";
$l['all']['NextInvoiceDue'] = "Prochaine Échéance de Facture";
$l['all']['PostalInvoice'] = "Facture par Courrier";
$l['all']['FaxInvoice'] = "Facture par Fax";
$l['all']['EmailInvoice'] = "Facture par E-mail";

$l['all']['ClientName'] = "Nom du Client";
$l['all']['Date'] = "Date";

$l['all']['edit'] = "modifier";
$l['all']['del'] = "Supprimer";
$l['all']['groupslist'] = "liste-des-groupes";
$l['all']['TestUser'] = "Tester l'Utilisateur";
$l['all']['Accounting'] = "Comptabilité (Accounting)";
$l['all']['RADIUSReply'] = "Réponse RADIUS (Reply)";

$l['all']['Disconnect'] = "Déconnecter de force";

$l['all']['Debug'] = "Débogage";
$l['all']['Timeout'] = "Délai d'attente (Timeout)";
$l['all']['Retries'] = "Tentatives";
$l['all']['Count'] = "Compteur / Nombre";
$l['all']['Requests'] = "Requêtes";

$l['all']['DatabaseHostname'] = "Nom d'hôte de la Base de Données";
$l['all']['DatabasePort'] = "Numéro de Port de la Base de Données";
$l['all']['DatabaseUser'] = "Utilisateur de la Base de Données";
$l['all']['DatabasePass'] = "Mot de passe de la Base de Données";
$l['all']['DatabaseName'] = "Nom de la Base de Données";

$l['all']['PrimaryLanguage'] = "Langue Principale";

$l['all']['PagesLogging'] = "Enregistrer la visite des pages (Logs)";
$l['all']['QueriesLogging'] = "Enregistrer les requêtes SQL (rapports, graphiques...)";
$l['all']['ActionsLogging'] = "Enregistrer les actions (soumissions de formulaires)";
$l['all']['FilenameLogging'] = "Fichier de Log (chemin absolu)";
$l['all']['LoggingDebugOnPages'] = "Afficher les informations de débogage sur les pages";
$l['all']['LoggingDebugInfo'] = "Enregistrer les informations de débogage";

$l['all']['PasswordHidden'] = "Masquer les mots de passe (afficher des astérisques)";
$l['all']['TablesListing'] = "Nombre de lignes/enregistrements par page de liste";
$l['all']['TablesListingNum'] = "Activer la numérotation des listes et tableaux";
$l['all']['AjaxAutoComplete'] = "Activer l'auto-complétion Ajax";

$l['all']['RadiusServer'] = "Serveur RADIUS";
$l['all']['RadiusPort'] = "Port RADIUS";

$l['all']['UsernamePrefix'] = "Préfixe du Nom d'Utilisateur";

$l['all']['batchName'] = "ID / Nom du Lot (Batch)";
$l['all']['batchDescription'] = "Description du Lot";

$l['all']['NumberInstances'] = "Nombre d'instances à créer";
$l['all']['UsernameLength'] = "Longueur du nom d'utilisateur";
$l['all']['PasswordLength'] = "Longueur du mot de passe";

$l['all']['Expiration'] = "Expiration";
$l['all']['MaxAllSession'] = "Session Totale Maximale (Max-All-Session)";
$l['all']['SessionTimeout'] = "Temps de Session Limite (Session-Timeout)";
$l['all']['IdleTimeout'] = "Temps d'Inactivité Limite (Idle-Timeout)";

$l['all']['DBEngine'] = "Moteur de BDD";
$l['all']['radcheck'] = "radcheck (Vérifications)";
$l['all']['radreply'] = "radreply (Réponses)";
$l['all']['radgroupcheck'] = "radgroupcheck (Vérif. Groupes)";
$l['all']['radgroupreply'] = "radgroupreply (Rép. Groupes)";
$l['all']['usergroup'] = "usergroup (Groupes Utilisateurs)";
$l['all']['radacct'] = "radacct (Connexions/Comptabilité)";
$l['all']['operators'] = "operators (Administrateurs)";
$l['all']['operators_acl'] = "operators_acl (ACL Admin)";
$l['all']['operators_acl_files'] = "operators_acl_files (Fichiers ACL)";
$l['all']['billingrates'] = "Tarifs de facturation";
$l['all']['hotspots'] = "Hotspots";
$l['all']['node'] = "Nœud (Node)";
$l['all']['nas'] = "nas (Routeurs/Équipements)";
$l['all']['hunt'] = "radhuntgroup (Groupes de Chasse)";
$l['all']['radpostauth'] = "radpostauth (Historique Authentifications)";
$l['all']['radippool'] = "radippool (Pools d'adresses IP)";
$l['all']['userinfo'] = "userinfo (Infos Utilisateurs)";
$l['all']['dictionary'] = "Dictionnaire";
$l['all']['realms'] = "Royaumes (Realms)";
$l['all']['proxys'] = "Proxys";
$l['all']['billingpaypal'] = "Facturation PayPal";
$l['all']['billingmerchant'] = "Facturation Marchande";
$l['all']['billingplans'] = "Plans de Facturation";
$l['all']['billinghistory'] = "Historique de Facturation";
$l['all']['billinginfo'] = "Infos Facturation Utilisateur";

$l['all']['CreateIncrementingUsers'] = "Créer des Utilisateurs Incrémentaux";
$l['all']['CreateRandomUsers'] = "Créer des Utilisateurs Aléatoires (Tickets)";
$l['all']['StartingIndex'] = "Index de Début";
$l['all']['EndingIndex'] = "Index de Fin";
$l['all']['RandomChars'] = "Caractères Aléatoires Autorisés";
$l['all']['Memfree'] = "Mémoire Libre";
$l['all']['Uptime'] = "Temps d'Activité (Uptime)";
$l['all']['BandwidthUp'] = "Bande Passante Montante (Upload)";
$l['all']['BandwidthDown'] = "Bande Passante Descendante (Download)";

$l['all']['BatchCost'] = "Coût du Lot (Batch)";

$l['all']['PaymentStatus'] = "Statut du Paiement";
$l['all']['FirstName'] = "Prénom";
$l['all']['LastName'] = "Nom de Famille";
$l['all']['VendorType'] = "Plateforme Marchande";
$l['all']['PayerStatus'] = "Statut du Payeur";
$l['all']['PaymentAddressStatus'] = "Statut de l'Adresse de Paiement";
$l['all']['PayerEmail'] = "E-mail du Payeur";
$l['all']['TxnId'] = "ID de la Transaction";
$l['all']['PlanActive'] = "Plan Actif";
$l['all']['PlanTimeType'] = "Type de Temps du Forfait";
$l['all']['PlanTimeBank'] = "Banque de Temps du Forfait";
$l['all']['PlanTimeRefillCost'] = "Coût de Recharge de Temps";
$l['all']['PlanTrafficRefillCost'] = "Coût de Recharge de Trafic";
$l['all']['PlanBandwidthUp'] = "Débit Montant du Forfait (Upload)";
$l['all']['PlanBandwidthDown'] = "Débit Descendant du Forfait (Download)";
$l['all']['PlanTrafficTotal'] = "Volume de Trafic Total du Forfait";
$l['all']['PlanTrafficDown'] = "Volume Descendant du Forfait (Download)";
$l['all']['PlanTrafficUp'] = "Volume Montant du Forfait (Upload)";
$l['all']['PlanRecurring'] = "Forfait Récurrent (Abonnement)";
$l['all']['PlanRecurringPeriod'] = "Période de Récurrence du Forfait";
$l['all']['planRecurringBillingSchedule'] = "Calendrier de Facturation Récurrente";
$l['all']['PlanCost'] = "Coût du Forfait";
$l['all']['PlanSetupCost'] = "Frais de Mise en Service du Forfait";
$l['all']['PlanTax'] = "Taxe du Forfait";
$l['all']['PlanCurrency'] = "Devise du Forfait";
$l['all']['PlanGroup'] = "Profil associé au Forfait (Groupe)";
$l['all']['PlanType'] = "Type de Forfait";
$l['all']['PlanName'] = "Nom du Forfait";
$l['all']['PlanId'] = "ID du Forfait";

$l['all']['UserId'] = "ID de l'Utilisateur";

$l['all']['Invoice'] = "Facture";
$l['all']['InvoiceID'] = "ID de la Facture";
$l['all']['InvoiceItems'] = "Éléments de la Facture";
$l['all']['InvoiceStatus'] = "Statut de la Facture";

$l['all']['InvoiceType'] = "Type de Facture";
$l['all']['Amount'] = "Montant";
$l['all']['Total'] = "Total";
$l['all']['TotalInvoices'] = "Total des Factures";

$l['all']['PayTypeName'] = "Nom du Type de Paiement";
$l['all']['PayTypeNotes'] = "Description du Type de Paiement";
$l['all']['payment_type'] = "types de paiement";
$l['all']['payments'] = "paiements";
$l['all']['PaymentId'] = "ID du Paiement";
$l['all']['PaymentInvoiceID'] = "ID de la Facture";
$l['all']['PaymentAmount'] = "Montant";
$l['all']['PaymentDate'] = "Date";
$l['all']['PaymentType'] = "Type de Paiement";
$l['all']['PaymentNotes'] = "Notes de Paiement";

$l['all']['Quantity'] = "Quantité";
$l['all']['ReceiverEmail'] = "E-mail du Destinataire";
$l['all']['Business'] = "Entreprise";
$l['all']['Tax'] = "Taxe / TVA";
$l['all']['Cost'] = "Coût";
$l['all']['TotalCost'] = "Coût Total";
$l['all']['TransactionFee'] = "Frais de Transaction";
$l['all']['PaymentCurrency'] = "Devise du Paiement";
$l['all']['AddressRecipient'] = "Destinataire de l'Adresse";
$l['all']['Street'] = "Rue / Adresse";
$l['all']['Country'] = "Pays";
$l['all']['CountryCode'] = "Code Pays";
$l['all']['City'] = "Ville";
$l['all']['State'] = "Région / État";
$l['all']['Zip'] = "Code Postal";

$l['all']['BusinessName'] = "Nom de l'Entreprise";
$l['all']['BusinessPhone'] = "Téléphone de l'Entreprise";
$l['all']['BusinessAddress'] = "Adresse de l'Entreprise";
$l['all']['BusinessWebsite'] = "Site Web de l'Entreprise";
$l['all']['BusinessEmail'] = "E-mail de l'Entreprise";
$l['all']['BusinessContactPerson'] = "Personne de Contact";
$l['all']['DBPasswordEncryption'] = "Type de Chiffrement du Mot de Passe en BDD";

$l['all']['Calling Station ID'] = "Calling Station ID (MAC / Téléphone)";
$l['all']['Framed IP Address'] = "Framed IP Address (Adresse IP Fixe)";

$l['all']['NotDefined'] = '<abbr title="non défini">(n/d)</abbr>';
$l['all']['NotAvailable'] = '<abbr title="non disponible">(n/d)</abbr>';

/* **********************************************************************************
 * Login page text
 ***********************************************************************************/

$l['text']['LoginRequired'] = "Connexion Requise";
$l['text']['LoginPlease'] = "Veuillez vous connecter";
$l['text']['LoginSSO'] = "Se connecter avec le SSO";
$l['text']['LoginOr'] = "ou";

/* **********************************************************************************
 * Tooltips and form-field hints
 ***********************************************************************************/

$l['Tooltip']['batchNameTooltip'] = "Fournir un nom d'identifiant pour la création de ce lot (batch)";
$l['Tooltip']['batchDescriptionTooltip'] = "Fournir une description générale concernant la création de ce lot";
$l['Tooltip']['portalPasswordKeepTooltip'] = "Pour un utilisateur existant, laissez ce champ vide pour conserver le mot de passe actuel du portail.";

$l['Tooltip']['hotspotTooltip'] = "Choisir le nom du hotspot auquel cette instance de lot est associée";

$l['Tooltip']['startingIndexTooltip'] = "Indiquer l'index de départ à partir duquel créer l'utilisateur";
$l['Tooltip']['planTooltip'] = "Sélectionner un forfait à associer à l'utilisateur";

$l['Tooltip']['InvoiceEdit'] = "Modifier la Facture";
$l['Tooltip']['invoiceTypeTooltip'] = "";
$l['Tooltip']['invoiceStatusTooltip'] = "";
$l['Tooltip']['invoiceID'] = "Saisir l'identifiant (ID) de la facture";
$l['Tooltip']['user_idTooltip'] = "ID de l'utilisateur";

$l['Tooltip']['amountTooltip'] = "";
$l['Tooltip']['taxTooltip'] = "";

$l['Tooltip']['PayTypeName'] = "Saisir le nom du type de paiement";
$l['Tooltip']['EditPayType'] = "Modifier le Type de Paiement";
$l['Tooltip']['RemovePayType'] = "Supprimer le Type de Paiement";
$l['Tooltip']['paymentTypeTooltip'] = "Le nom convivial du type de paiement,<br/>pour décrire l'objet du paiement";
$l['Tooltip']['paymentTypeNotesTooltip'] = "La description du type de paiement, pour décrire<br/>le fonctionnement de ce type de paiement";
$l['Tooltip']['generatePasswordTooltip'] = "Si « oui » est sélectionné, un mot de passe aléatoire de 8 caractères est généré lorsque le champ mot de passe du CSV est vide.";
$l['Tooltip']['CSVDataGeneratePasswordHint'] = "Laissez le champ mot de passe vide pour en générer un lorsque Générer le mot de passe est réglé sur oui.";
$l['Tooltip']['EditPayment'] = "Modifier le Paiement";
$l['Tooltip']['PaymentId'] = "L'ID du Paiement";
$l['Tooltip']['RemovePayment'] = "Supprimer le Paiement";
$l['Tooltip']['paymentInvoiceTooltip'] = "La facture associée à ce paiement";

$l['Tooltip']['Username'] = "Saisir le nom d'utilisateur";
$l['Tooltip']['BatchName'] = "Saisir le nom du lot";
$l['Tooltip']['UsernameWildcard'] = "Note : un caractère générique (wildcard) sera automatiquement ajouté à la chaîne saisie.";
$l['Tooltip']['HotspotName'] = "Saisir le nom du hotspot";
$l['Tooltip']['NasName'] = "Saisir le nom du NAS";
$l['Tooltip']['GroupName'] = "Saisir le nom du groupe";
$l['Tooltip']['AttributeName'] = "Saisir le nom de l'attribut";
$l['Tooltip']['VendorName'] = "Sélectionner le nom du vendeur";
$l['Tooltip']['PoolName'] = "Saisir le nom du pool";
$l['Tooltip']['IPAddress'] = "Saisir l'adresse IP";
$l['Tooltip']['Filter'] = "Saisir une chaîne alphanumérique ou laisser vide pour tout lister";
$l['Tooltip']['Date'] = "Sélectionner une date";
$l['Tooltip']['RateName'] = "Saisir le nom du tarif";
$l['Tooltip']['OperatorName'] = "Saisir le nom de l'opérateur / admin";
$l['Tooltip']['BillingPlanName'] = "Saisir le nom du plan de facturation";
$l['Tooltip']['PlanName'] = "Saisir le nom du forfait";

$l['Tooltip']['EditRate'] = "Modifier le Tarif";
$l['Tooltip']['RemoveRate'] = "Supprimer le Tarif";

$l['Tooltip']['rateNameTooltip'] = "Le nom convivial du tarif,<br/>pour décrire l'objet de ce tarif";
$l['Tooltip']['rateTypeTooltip'] = "Le type de tarif, pour décrire<br/>le fonctionnement de la tarification";
$l['Tooltip']['rateCostTooltip'] = "Le montant du coût du tarif";

$l['Tooltip']['planNameTooltip'] = "Le nom du Forfait. C'est un nom convivial décrivant les caractéristiques de l'offre";
$l['Tooltip']['planIdTooltip'] = "";
$l['Tooltip']['planTimeTypeTooltip'] = "";
$l['Tooltip']['planTimeBankTooltip'] = "";
$l['Tooltip']['planTimeRefillCostTooltip'] = "";
$l['Tooltip']['planTrafficRefillCostTooltip'] = "";
$l['Tooltip']['planBandwidthUpTooltip'] = "";
$l['Tooltip']['planBandwidthDownTooltip'] = "";
$l['Tooltip']['planTrafficTotalTooltip'] = "";
$l['Tooltip']['planTrafficDownTooltip'] = "";
$l['Tooltip']['planTrafficUpTooltip'] = "";

$l['Tooltip']['planRecurringTooltip'] = "";
$l['Tooltip']['planRecurringBillingScheduleTooltip'] = "";
$l['Tooltip']['planRecurringPeriodTooltip'] = "";
$l['Tooltip']['planCostTooltip'] = "";
$l['Tooltip']['planSetupCostTooltip'] = "";
$l['Tooltip']['planTaxTooltip'] = "";
$l['Tooltip']['planCurrencyTooltip'] = "";
$l['Tooltip']['planGroupTooltip'] = "";

$l['Tooltip']['EditIPPool'] = "Modifier le Pool d'IP";
$l['Tooltip']['RemoveIPPool'] = "Supprimer le Pool d'IP";
$l['Tooltip']['EditIPAddress'] = "Modifier l'Adresse IP";
$l['Tooltip']['RemoveIPAddress'] = "Supprimer l'Adresse IP";

$l['Tooltip']['BusinessNameTooltip'] = "";
$l['Tooltip']['BusinessPhoneTooltip'] = "";
$l['Tooltip']['BusinessAddressTooltip'] = "";
$l['Tooltip']['BusinessWebsiteTooltip'] = "";
$l['Tooltip']['BusinessEmailTooltip'] = "";
$l['Tooltip']['BusinessContactPersonTooltip'] = "";

$l['Tooltip']['proxyNameTooltip'] = "Nom du Proxy";
$l['Tooltip']['proxyRetryDelayTooltip'] = "Le temps (en secondes) d'attente avant de renvoyer la requête relayée si le proxy ne répond pas.";
$l['Tooltip']['proxyRetryCountTooltip'] = "Le nombre de tentatives d'envoi avant d'abandonner et d'envoyer un message de rejet (reject) au NAS.";
$l['Tooltip']['proxyDeadTimeTooltip'] = "Si le serveur d'accueil ne répond à aucune des tentatives successives, FreeRADIUS cessera de lui envoyer des requêtes et le marquera comme 'mort' (dead).";
$l['Tooltip']['proxyDefaultFallbackTooltip'] = "Si aucun des domaines (realms) correspondants exacts n'a répondu, nous pouvons essayer le";
$l['Tooltip']['realmNameTooltip'] = "Nom du Domaine (Realm)";
$l['Tooltip']['realmTypeTooltip'] = "Définir sur 'radius' par défaut";
$l['Tooltip']['realmSecretTooltip'] = "Secret partagé RADIUS du Domaine (Realm)";
$l['Tooltip']['realmAuthhostTooltip'] = "Hôte d'authentification du Domaine (Realm)";
$l['Tooltip']['realmAccthostTooltip'] = "Hôte de comptabilité (accounting) du Domaine (Realm)";
$l['Tooltip']['realmLdflagTooltip'] = "Permet la répartition de charge (load balancing). Les valeurs autorisées sont 'fail_over' et 'round_robin'.";
$l['Tooltip']['realmNostripTooltip'] = "Indique s'il faut supprimer ou non le suffixe du domaine (realm)";
$l['Tooltip']['realmHintsTooltip'] = "";
$l['Tooltip']['realmNotrealmTooltip'] = "";

$l['Tooltip']['vendorNameTooltip'] = "Le nom du vendeur (ex : Cisco, Mikrotik, etc.).";
$l['Tooltip']['typeTooltip'] = "Le type de données de cet attribut (ex : string, integer, date, ipaddr, etc.).";
$l['Tooltip']['attributeTooltip'] = "Le nom de l'attribut (ex : Framed-IP-Address, Expiration, etc.).";

$l['Tooltip']['RecommendedOPTooltip'] = "L'opérateur recommandé pour cet attribut (ex : :=, ==, !=, etc.).";
$l['Tooltip']['RecommendedTableTooltip'] = "La table cible recommandée pour cet attribut (check ou reply).";
$l['Tooltip']['RecommendedTooltipTooltip'] = "Le texte à afficher sous forme d'info-bulle lors du choix de cet attribut (ex : l'adresse IP de l'utilisateur, etc.).";
$l['Tooltip']['RecommendedHelperTooltip'] = "La fonction d'assistance qui sera disponible lors du choix de cet attribut.";

$l['Tooltip']['AttributeEdit'] = "Modifier l'Attribut";

$l['Tooltip']['BatchDetails'] = "Détails du Lot";

$l['Tooltip']['UserEdit'] = "Modifier l'Utilisateur";
$l['Tooltip']['HotspotEdit'] = "Modifier le Hotspot";
$l['Tooltip']['EditNAS'] = "Modifier le NAS";
$l['Tooltip']['RemoveNAS'] = "Supprimer le NAS";
$l['Tooltip']['EditHG'] = "Modifier le HuntGroup";
$l['Tooltip']['RemoveHG'] = "Supprimer le HuntGroup";
$l['Tooltip']['hgNasIpAddress'] = "Saisir l'adresse Hôte/IP";
$l['Tooltip']['hgGroupName'] = "Saisir le nom de groupe pour le NAS";
$l['Tooltip']['hgNasPortId'] = "Saisir l'ID du port NAS";
$l['Tooltip']['EditUserGroup'] = "Modifier le Groupe Utilisateur";
$l['Tooltip']['ListUserGroups'] = "Lister les Groupes Utilisateurs";
$l['Tooltip']['DeleteUserGroup'] = "Supprimer l'Association au Groupe Utilisateur";

$l['Tooltip']['EditProfile'] = "Modifier le Profil";

$l['Tooltip']['EditRealm'] = "Modifier le Realm";
$l['Tooltip']['EditProxy'] = "Modifier le Proxy";

$l['Tooltip']['EditGroup'] = "Modifier le Groupe";



$l['FormField']['mngradnasnew.php']['ToolTip']['NasShortname'] = "(nom descriptif)";

$l['FormField']['mngradusergroupdel.php']['ToolTip']['Groupname'] = "Si vous spécifiez un groupe, seul l'enregistrement correspondant à la fois au nom d'utilisateur et au groupe spécifié sera supprimé. Si vous omettez le groupe, tous les enregistrements de cet utilisateur particulier seront supprimés !";

$l['Tooltip']['usernameTooltip'] = "Exemple : jean_dupont. L'identifiant exact que l'utilisateur utilisera pour se connecter au système.";
$l['Tooltip']['passwordTypeTooltip'] = "Exemple : Cleartext-Password, MD5-Password, SHA1-Password. Le type de mot de passe utilisé pour authentifier l'utilisateur dans RADIUS.";
$l['Tooltip']['passwordTooltip'] = "Exemple : P@ssw0rd!. Le mot de passe de l'utilisateur. Notez que certains systèmes sont sensibles à la casse (majuscules/minuscules), soyez donc vigilant.";
$l['Tooltip']['groupTooltip'] = "Exemple : Utilisateurs_Premium. Le groupe auquel l'utilisateur sera ajouté. En ajoutant un utilisateur à un groupe spécifique, il devient soumis aux attributs de ce groupe.";
$l['Tooltip']['macaddressTooltip'] = "Exemple : 00:AA:BB:CC:DD:EE. Le format de l'adresse MAC doit être identique à celui envoyé par le NAS. Habituellement, il s'agit d'une suite sans caractères de séparation.";
$l['Tooltip']['pincodeTooltip'] = "Exemple : khrivnxufi101. Saisissez le code PIN exact que l'utilisateur va utiliser. Vous pouvez utiliser des caractères alphanumériques ; le code PIN est sensible à la casse.";
$l['Tooltip']['usernamePrefixTooltip'] = "Exemple : TMP_ POP_ WIFI1_. Ce préfixe sera ajouté au tout début du nom d'utilisateur généré.";
$l['Tooltip']['instancesToCreateTooltip'] = "Exemple : 100. Le nombre d'utilisateurs aléatoires à créer avec le profil spécifié.";
$l['Tooltip']['lengthOfUsernameTooltip'] = "Exemple : 8. La longueur du nom d'utilisateur à générer. Plage recommandée : 8-12 caractères.";
$l['Tooltip']['lengthOfPasswordTooltip'] = "Exemple : 8. La longueur du mot de passe à générer. Plage recommandée : 8-12 caractères.";
$l['Tooltip']['hotspotNameTooltip'] = "Exemple : Hotel Stratocaster. Un nom convivial pour identifier le hotspot.";
$l['Tooltip']['hotspotMacaddressTooltip'] = "Exemple : 00-aa-bb-cc-dd-ee. L'adresse MAC du NAS.";
$l['Tooltip']['geocodeTooltip'] = "Exemple : -1.002,-2.201. Ce sont les coordonnées géographiques utilisées pour localiser précisément le Hotspot/NAS sur la carte (voir SIG).";

$l['Tooltip']['reassignplanprofiles'] = "Si activé, lors de l'application des informations de l'utilisateur,<br/>les profils listés dans l'onglet Profils seront ignorés et<br/>les profils seront réassignés sur la base de l'association de profil des Forfaits";

/* **********************************************************************************
 * Links and buttons
 ***********************************************************************************/

$l['button']['DashboardSettings'] = "Paramètres du Tableau de Bord";

$l['button']['GenerateReport'] = "Générer le Rapport";

$l['button']['ListPayTypes'] = "Lister les Types de Paiement";
$l['button']['NewPayType'] = "Nouveau Type de Paiement";
$l['button']['EditPayType'] = "Modifier le Type de Paiement";
$l['button']['RemovePayType'] = "Supprimer le Type de Paiement";
$l['button']['ListPayments'] = "Lister les Paiements";
$l['button']['NewPayment'] = "Nouveau Paiement";
$l['button']['EditPayment'] = "Modifier le Paiement";
$l['button']['RemovePayment'] = "Supprimer le Paiement";

$l['button']['NewUsers'] = "Nouveaux Utilisateurs";

$l['button']['ClearSessions'] = "Vider les Sessions";
$l['button']['CSVExport'] = "Export CSV";
$l['button']['Dashboard'] = "Tableau de Bord";
$l['button']['BackToDashboard'] = "Retour au tableau de bord";
$l['button']['MailSettings'] = "Paramètres de Messagerie";

$l['button']['Batch'] = "Lot (Batch)";
$l['button']['BatchHistory'] = "Historique des Lots";
$l['button']['BatchDetails'] = "Détails du Lot";

$l['button']['ListRates'] = "Lister les Tarifs";
$l['button']['NewRate'] = "Nouveau Tarif";
$l['button']['EditRate'] = "Modifier le Tarif";
$l['button']['RemoveRate'] = "Supprimer le Tarif";

$l['button']['ListPlans'] = "Lister les Forfaits";
$l['button']['NewPlan'] = "Nouveau Forfait";
$l['button']['EditPlan'] = "Modifier le Forfait";
$l['button']['RemovePlan'] = "Supprimer le Forfait";

$l['button']['ListInvoices'] = "Lister les Factures";
$l['button']['NewInvoice'] = "Nouvelle Facture";
$l['button']['EditInvoice'] = "Modifier la Facture";
$l['button']['RemoveInvoice'] = "Supprimer la Facture";

$l['button']['ListRealms'] = "Lister les Royaumes (Realms)";
$l['button']['NewRealm'] = "Nouveau Royaume";
$l['button']['EditRealm'] = "Modifier le Royaume";
$l['button']['RemoveRealm'] = "Supprimer le Royaume";

$l['button']['ListProxys'] = "Lister les Proxys";
$l['button']['NewProxy'] = "Nouveau Proxy";
$l['button']['EditProxy'] = "Modifier le Proxy";
$l['button']['RemoveProxy'] = "Supprimer le Proxy";

$l['button']['ListAttributesforVendor'] = "Attributs pour le Vendeur :";
$l['button']['NewVendorAttribute'] = "Nouvel Attribut de Vendeur";
$l['button']['EditVendorAttribute'] = "Modifier l'Attribut de Vendeur";
$l['button']['SearchVendorAttribute'] = "Rechercher l'Attribut";
$l['button']['RemoveVendorAttribute'] = "Supprimer l'Attribut de Vendeur";
$l['button']['ImportVendorDictionary'] = "Importer un Dictionnaire de Vendeur";

$l['button']['BetweenDates'] = "Entre les Dates :";
$l['button']['Where'] = "Où (Condition)";
$l['button']['AccountingFieldsinQuery'] = "Champs d'Accounting dans la Requête :";
$l['button']['OrderBy'] = "Trier Par";
$l['button']['HotspotAccounting'] = "Comptabilité Hotspot";
$l['button']['HotspotsComparison'] = "Comparaison de Hotspots";

$l['button']['CleanupStaleSessions'] = "Nettoyer les Sessions Figées";
$l['button']['DeleteAccountingRecords'] = "Supprimer les Journaux d'Accounting";

$l['button']['ListUsers'] = "Lister les Utilisateurs";
$l['button']['ListBatches'] = "Lister les Lots";
$l['button']['RemoveBatch'] = "Supprimer le Lot";
$l['button']['ImportUsers'] = "Importer des Utilisateurs";
$l['button']['NewUser'] = "Nouvel Utilisateur";
$l['button']['NewUserQuick'] = "Nouvel Utilisateur - Ajout Rapide";
$l['button']['BatchAddUsers'] = "Ajouter des Utilisateurs en Masse";
$l['button']['EditUser'] = "Modifier l'Utilisateur";
$l['button']['SearchUsers'] = "Rechercher des Utilisateurs";
$l['button']['RemoveUsers'] = "Supprimer des Utilisateurs";
$l['button']['ListHotspots'] = "Lister les Hotspots";
$l['button']['NewHotspot'] = "Nouveau Hotspot";
$l['button']['EditHotspot'] = "Modifier le Hotspot";
$l['button']['RemoveHotspot'] = "Supprimer le Hotspot";

$l['button']['ListIPPools'] = "Lister les Pools d'IP";
$l['button']['NewIPPool'] = "Nouveau Pool d'IP";
$l['button']['EditIPPool'] = "Modifier le Pool d'IP";
$l['button']['RemoveIPPool'] = "Supprimer le Pool d'IP";

$l['button']['ListNAS'] = "Lister les NAS";
$l['button']['NewNAS'] = "Nouveau NAS (MikroTik)";
$l['button']['EditNAS'] = "Modifier le NAS";
$l['button']['RemoveNAS'] = "Supprimer le NAS";
$l['button']['ListHG'] = "Lister les HuntGroups";
$l['button']['NewHG'] = "Nouveau HuntGroup";
$l['button']['EditHG'] = "Modifier le HuntGroup";
$l['button']['RemoveHG'] = "Supprimer le HuntGroup";
$l['button']['ListUserGroup'] = "Lister les Associations Utilisateur-Groupe";
$l['button']['ListUsersGroup'] = "Lister les Groupes de l'Utilisateur";
$l['button']['NewUserGroup'] = "Nouvelle Association Utilisateur-Groupe";
$l['button']['EditUserGroup'] = "Modifier l'Association Utilisateur-Groupe";
$l['button']['RemoveUserGroup'] = "Supprimer l'Association Utilisateur-Groupe";

$l['button']['ListProfiles'] = "Lister les Profils";
$l['button']['NewProfile'] = "Nouveau Profil (Débit)";
$l['button']['EditProfile'] = "Modifier le Profil";
$l['button']['DuplicateProfile'] = "Dupliquer le Profil";
$l['button']['RemoveProfile'] = "Supprimer le Profil";



$l['button']['UserAccounting'] = "Comptabilité Utilisateur";
$l['button']['IPAccounting'] = "Comptabilité par IP";
$l['button']['NASIPAccounting'] = "Comptabilité par IP du NAS";
$l['button']['NASIPAccountingOnlyActive'] = "Afficher uniquement les actifs";
$l['button']['DateAccounting'] = "Comptabilité par Date";
$l['button']['AllRecords'] = "Tous les Enregistrements";
$l['button']['ActiveRecords'] = "Enregistrements Actifs";

$l['button']['PlanUsage'] = "Utilisation du Forfait";

$l['button']['OnlineUsers'] = "Utilisateurs en Ligne";
$l['button']['LastConnectionAttempts'] = "Dernières Tentatives de Connexion";
$l['button']['TopUser'] = "Top Utilisateurs";
$l['button']['History'] = "Historique";

$l['button']['ServerStatus'] = "Statut du Serveur";
$l['button']['ServicesStatus'] = "Statut des Services";

$l['button']['daloRADIUSLog'] = "Journal (Log) daloRADIUS";
$l['button']['RadiusLog'] = "Journal (Log) FreeRADIUS";
$l['button']['SystemLog'] = "Journal (Log) Système";
$l['button']['BootLog'] = "Journal (Log) de Démarrage";

$l['button']['UserLogins'] = "Connexions Utilisateur";
$l['button']['UserDownloads'] = "Téléchargements (Downloads) Utilisateur";
$l['button']['UserUploads'] = "Envois (Uploads) Utilisateur";
$l['button']['TotalLogins'] = "Total des Connexions";
$l['button']['TotalTraffic'] = "Trafic Total";
$l['button']['LoggedUsers'] = "Utilisateurs Connectés";

$l['button']['ViewMAP'] = "Voir la Carte (MAP)";
$l['button']['EditMAP'] = "Modifier la Carte (MAP)";
$l['button']['RegisterGoogleMapsAPI'] = "Enregistrer l'API Google Maps";

$l['button']['UserSettings'] = "Paramètres Utilisateur";
$l['button']['DatabaseSettings'] = "Paramètres de la Base de Données";
$l['button']['LanguageSettings'] = "Paramètres de Langue";
$l['button']['LoggingSettings'] = "Paramètres de Journalisation (Logs)";
$l['button']['InterfaceSettings'] = "Paramètres de l'Interface";

$l['button']['ReAssignPlanProfiles'] = "Réassigner les Profils de Forfaits";

$l['button']['TestUserConnectivity'] = "Tester la Connectivité de l'Utilisateur";
$l['button']['DisconnectUser'] = "Déconnecter l'Utilisateur";

$l['button']['ManageBackups'] = "Gérer les Sauvegardes";
$l['button']['CreateBackups'] = "Créer des Sauvegardes";

$l['button']['ListOperators'] = "Lister les Opérateurs / Admins";
$l['button']['NewOperator'] = "Nouvel Opérateur / Admin";
$l['button']['EditOperator'] = "Modifier l'Opérateur / Admin";
$l['button']['RemoveOperator'] = "Supprimer l'Opérateur / Admin";

$l['button']['ProcessQuery'] = "Exécuter la Requête";

/* **********************************************************************************
 * Form action buttons
 ***********************************************************************************/

$l['buttons']['savesettings'] = "Enregistrer les paramètres";
$l['buttons']['apply'] = "Appliquer";
$l['buttons']['downloadGeneratedPasswordsCSV'] = "Télécharger le CSV des mots de passe générés";

/* **********************************************************************************
 * Titles (fieldsets, tables, tabs)
 ***********************************************************************************/

$l['title']['ImportUsers'] = "Importer des Utilisateurs";

$l['title']['Dashboard'] = "Tableau de Bord";
$l['title']['DashboardAlerts'] = "Alertes";

$l['title']['Invoice'] = "Facture";
$l['title']['Invoices'] = "Factures";
$l['title']['InvoiceRemoval'] = "Suppression de Facture";
$l['title']['Payments'] = "Paiements";
$l['title']['Items'] = "Éléments";

$l['title']['PayTypeInfo'] = "Informations sur le Type de Paiement";
$l['title']['PaymentInfo'] = "Informations sur le Paiement";

$l['title']['RateInfo'] = "Informations sur le Tarif";
$l['title']['PlanInfo'] = "Informations sur le Forfait";
$l['title']['TimeSettings'] = "Paramètres de Temps";
$l['title']['BandwidthSettings'] = "Paramètres de Bande Passante";
$l['title']['PlanRemoval'] = "Suppression de Forfait";

$l['title']['BatchRemoval'] = "Suppression de Lot (Batch)";

$l['title']['Backups'] = "Sauvegardes";
$l['title']['FreeRADIUSTables'] = "Tables FreeRADIUS";
$l['title']['daloRADIUSTables'] = "Tables daloRADIUS";

$l['title']['IPPoolInfo'] = "Informations sur le Pool d'IP";

$l['title']['BusinessInfo'] = "Informations sur l'Entreprise";

$l['title']['CleanupRecordsByUsername'] = "Par Nom d'Utilisateur";
$l['title']['CleanupRecordsByDate'] = "Par Date";
$l['title']['DeleteRecords'] = "Supprimer les Enregistrements";

$l['title']['RealmInfo'] = "Informations sur le Royaume (Realm)";

$l['title']['ProxyInfo'] = "Informations sur le Proxy";

$l['title']['VendorAttribute'] = "Attribut de Vendeur";

$l['title']['AccountRemoval'] = "Suppression de Compte";
$l['title']['AccountInfo'] = "Informations sur le Compte";

$l['title']['Profiles'] = "Profils";
$l['title']['ProfileInfo'] = "Informations sur le Profil";

$l['title']['GroupInfo'] = "Informations sur le Groupe";
$l['title']['GroupAttributes'] = "Attributs du Groupe";

$l['title']['NASInfo'] = "Informations sur le NAS";
$l['title']['NASAdvanced'] = "Paramètres Avancés du NAS";
$l['title']['HGInfo'] = "Informations sur le HuntGroup";
$l['title']['UserInfo'] = "Informations sur l'Utilisateur";
$l['title']['BillingInfo'] = "Informations de Facturation";

$l['title']['Attributes'] = "Attributs";
$l['title']['ProfileAttributes'] = "Attributs du Profil";

$l['title']['HotspotInfo'] = "Informations sur le Hotspot";
$l['title']['HotspotRemoval'] = "Suppression de Hotspot";

$l['title']['ContactInfo'] = "Informations de Contact";

$l['title']['Plan'] = "Forfait / Plan";

$l['title']['Profile'] = "Profil";
$l['title']['Groups'] = "Groupes";
$l['title']['RADIUSCheck'] = "Attributs de Vérification (Check)";
$l['title']['RADIUSReply'] = "Attributs de Réponse (Reply)";

$l['title']['Settings'] = "Paramètres";
$l['title']['DatabaseSettings'] = "Paramètres de la Base de Données";
$l['title']['DatabaseTables'] = "Tables de la Base de Données";
$l['title']['AdvancedSettings'] = "Paramètres Avancés";

$l['title']['Advanced'] = "Avancé";
$l['title']['Optional'] = "Optionnel";

/* **********************************************************************************
 * Captions
 ***********************************************************************************/

$l['captions']['providebillratetodel'] = "Indiquer le type de tarif que vous souhaitez supprimer";
$l['captions']['detailsofnewrate'] = "Vous pouvez renseigner ci-dessous les détails du nouveau tarif";
$l['captions']['filldetailsofnewrate'] = "Remplir ci-dessous les détails pour la nouvelle entrée de tarif";

/* **********************************************************************************
 * Top navigation
 ***********************************************************************************/

$l['menu']['Home'] = "Accueil";
$l['menu']['Managment'] = "Gestion";
$l['menu']['Reports'] = "Rapports";
$l['menu']['Accounting'] = "Comptabilité";
$l['menu']['Billing'] = "Facturation";
$l['menu']['Gis'] = "SIG";
$l['menu']['Graphs'] = "Graphiques";
$l['menu']['Config'] = "Configuration";
$l['menu']['Help'] = "Aide";

/* **********************************************************************************
 * Sub navigation
 ***********************************************************************************/

$l['submenu']['General'] = "Général";
$l['submenu']['Reporting'] = "Rapports";
$l['submenu']['Maintenance'] = "Maintenance";
$l['submenu']['Operators'] = "Opérateurs";
$l['submenu']['Backup'] = "Sauvegarde";
$l['submenu']['Logs'] = "Journaux";
$l['submenu']['Status'] = "État";
$l['submenu']['Batch Users'] = "Utilisateurs en lot";
$l['submenu']['Dashboard'] = "Tableau de bord";
$l['submenu']['Users'] = "Utilisateurs";
$l['submenu']['Hotspots'] = "Hotspots";
$l['submenu']['Nas'] = "NAS";
$l['submenu']['User-Groups'] = "Groupes d'utilisateurs";
$l['submenu']['Profiles'] = "Profils";
$l['submenu']['HuntGroups'] = "Groupes de recherche";
$l['submenu']['Attributes'] = "Attributs";
$l['submenu']['Realm/Proxy'] = "Realm/Proxy";
$l['submenu']['IP-Pool'] = "Pool d'adresses IP";
$l['submenu']['POS'] = "POS";
$l['submenu']['Plans'] = "Forfaits";
$l['submenu']['Rates'] = "Tarifs";
$l['submenu']['Merchant-Transactions'] = "Transactions commerçant";
$l['submenu']['Billing-History'] = "Historique de facturation";
$l['submenu']['Invoices'] = "Factures";
$l['submenu']['Payments'] = "Paiements";
$l['submenu']['Custom'] = "Personnalisé";
$l['submenu']['Hotspot'] = "Hotspot";
$l['submenu']['Mail'] = "E-mail";

/* **********************************************************************************
 * Sidebar
 ***********************************************************************************/

// sidebar menu titles, section headings, link labels and form captions
// (see app/operators/include/menu/sidebar/)
$l['sidebar']['Accounting'] = "Comptabilité";
$l['sidebar']['AttributesManagement'] = "Gestion des attributs";
$l['sidebar']['BackupSettings'] = "Paramètres de sauvegarde";
$l['sidebar']['BatchManagement'] = "Gestion des lots";
$l['sidebar']['BatchUsers'] = "Utilisateurs par lot";
$l['sidebar']['Billing'] = "Facturation";
$l['sidebar']['CRONStatus'] = "État de CRON";
$l['sidebar']['Charts'] = "Graphiques";
$l['sidebar']['Configuration'] = "Configuration";
$l['sidebar']['CustomQuery'] = "Requête personnalisée";
$l['sidebar']['ExtendedCapabilities'] = "Fonctionnalités étendues";
$l['sidebar']['ExtendedPeripherals'] = "Périphériques étendus";
$l['sidebar']['Filter'] = "Filtre";
$l['sidebar']['FilterRADIUSReply'] = "Filtrer les enregistrements avec la réponse RADIUS sélectionnée";
$l['sidebar']['GIS'] = "SIG";
$l['sidebar']['GISMapping'] = "Cartographie SIG";
$l['sidebar']['GlobalSettings'] = "Paramètres globaux";
$l['sidebar']['Heartbeat'] = "Heartbeat";
$l['sidebar']['Help'] = "Aide";
$l['sidebar']['Home'] = "Accueil";
$l['sidebar']['HotspotsAccounting'] = "Comptabilité des hotspots";
$l['sidebar']['HotspotsManagement'] = "Gestion des hotspots";
$l['sidebar']['Huntgroup'] = "Huntgroup";
$l['sidebar']['HuntgroupsManagement'] = "Gestion des huntgroups";
$l['sidebar']['IPPoolsManagement'] = "Gestion des pools IP";
$l['sidebar']['InvoiceManagement'] = "Gestion des factures";
$l['sidebar']['InvoiceReport'] = "Rapport des factures";
$l['sidebar']['LinesCount'] = "Nombre de lignes";
$l['sidebar']['List'] = "Liste";
$l['sidebar']['LogFiles'] = "Fichiers journaux";
$l['sidebar']['Logs'] = "Journaux";
$l['sidebar']['Mail'] = "E-mail";
$l['sidebar']['Maintenance'] = "Maintenance";
$l['sidebar']['Management'] = "Gestion";
$l['sidebar']['MessageSettings'] = "Paramètres des messages";
$l['sidebar']['NASManagement'] = "Gestion des NAS";
$l['sidebar']['OperatorsManagement'] = "Gestion des opérateurs";
$l['sidebar']['OrderResultsBy'] = "Vous pouvez trier les résultats par : %s";
$l['sidebar']['OrderType'] = "Type de tri";
$l['sidebar']['OtherReports'] = "Autres rapports";
$l['sidebar']['PaymentsManagement'] = "Gestion des paiements";
$l['sidebar']['PaymentsTypesManagement'] = "Gestion des types de paiement";
$l['sidebar']['PlanAccounting'] = "Comptabilité des forfaits";
$l['sidebar']['PlansManagement'] = "Gestion des forfaits";
$l['sidebar']['PleaseInsertAValid'] = "Veuillez saisir un(e) %s valide";
$l['sidebar']['PleaseSelectA'] = "Veuillez sélectionner un(e) %s";
$l['sidebar']['PleaseSelectOneOrMultiple'] = "Veuillez sélectionner un ou plusieurs %s";
$l['sidebar']['PointOfSalesManagement'] = "Gestion des points de vente";
$l['sidebar']['ProfilesManagement'] = "Gestion des profils";
$l['sidebar']['ProxiesManagement'] = "Gestion des proxys";
$l['sidebar']['RAIDStatus'] = "État du RAID";
$l['sidebar']['RatesManagement'] = "Gestion des tarifs";
$l['sidebar']['ReadMore'] = "En savoir plus";
$l['sidebar']['RealmsManagement'] = "Gestion des realms";
$l['sidebar']['RecurringTasksSettings'] = "Paramètres des tâches récurrentes";
$l['sidebar']['ReportingSettings'] = "Paramètres des rapports";
$l['sidebar']['Reports'] = "Rapports";
$l['sidebar']['ShowOnlySelectedLines'] = "Afficher uniquement le nombre de lignes sélectionné";
$l['sidebar']['Status'] = "État";
$l['sidebar']['Support'] = "Support";
$l['sidebar']['TestEmail'] = "E-mail de test";
$l['sidebar']['TrackBillingHistory'] = "Suivi de l'historique de facturation";
$l['sidebar']['TrackMerchantTransactions'] = "Suivi des transactions marchandes";
$l['sidebar']['TrackRates'] = "Suivi des tarifs";
$l['sidebar']['TwoFactorAuthentication'] = "Authentification à deux facteurs";
$l['sidebar']['UPSStatus'] = "État de l'onduleur";
$l['sidebar']['UserCharts'] = "Graphiques utilisateur";
$l['sidebar']['UserGroupManagement'] = "Gestion utilisateur-groupe";
$l['sidebar']['UserReports'] = "Rapports utilisateur";
$l['sidebar']['UsersAccounting'] = "Comptabilité des utilisateurs";
$l['sidebar']['UsersManagement'] = "Gestion des utilisateurs";

/* **********************************************************************************
 * Operator dashboard
 ***********************************************************************************/

// operator dashboard strings (see app/operators/home-main.php)
$l['dashboard']['CurrentlyOnline'] = "Actuellement en ligne";
$l['dashboard']['GoToHotspotsList'] = "Aller à la liste des hotspots";
$l['dashboard']['GoToNASList'] = "Aller à la liste des NAS";
$l['dashboard']['GoToUsersList'] = "Aller à la liste des utilisateurs";
$l['dashboard']['LastMonthTopUsers'] = "Meilleurs utilisateurs du mois dernier";
$l['dashboard']['OnlineSince'] = "En ligne depuis";

/* **********************************************************************************
 * Graphs
 ***********************************************************************************/

$l['graphs']['Day'] = "Jour";
$l['graphs']['Month'] = "Mois";
$l['graphs']['Year'] = "Année";
$l['graphs']['Jan'] = "Janvier";
$l['graphs']['Feb'] = "Février";
$l['graphs']['Mar'] = "Mars";
$l['graphs']['Apr'] = "Avril";
$l['graphs']['May'] = "Mai";
$l['graphs']['Jun'] = "Juin";
$l['graphs']['Jul'] = "Juillet";
$l['graphs']['Aug'] = "Août";
$l['graphs']['Sep'] = "Septembre";
$l['graphs']['Oct'] = "Octobre";
$l['graphs']['Nov'] = "Novembre";
$l['graphs']['Dec'] = "Décembre";

/* **********************************************************************************
 * Contact info
 ***********************************************************************************/

$l['ContactInfo']['FirstName'] = "Prénom";
$l['ContactInfo']['LastName'] = "Nom de Famille";
$l['ContactInfo']['Email'] = "E-mail";
$l['ContactInfo']['Department'] = "Département / Service";
$l['ContactInfo']['WorkPhone'] = "Téléphone Professionnel";
$l['ContactInfo']['HomePhone'] = "Téléphone Fixe (Domicile)";
$l['ContactInfo']['Phone'] = "Téléphone";
$l['ContactInfo']['MobilePhone'] = "Téléphone Portable";
$l['ContactInfo']['Notes'] = "Notes / Remarques";
$l['ContactInfo']['EnableUserUpdate'] = "Autoriser la mise à jour par l'utilisateur";
$l['ContactInfo']['EnablePortalLogin'] = "Activer l'accès au Portail Utilisateur";
$l['ContactInfo']['PortalLoginPassword'] = "Mot de passe du Portail Utilisateur";

$l['ContactInfo']['OwnerName'] = "Nom du Propriétaire";
$l['ContactInfo']['OwnerEmail'] = "E-mail du Propriétaire";
$l['ContactInfo']['ManagerName'] = "Nom du Gérant / Responsable";
$l['ContactInfo']['ManagerEmail'] = "E-mail du Gérant / Responsable";
$l['ContactInfo']['Company'] = "Entreprise / Société";
$l['ContactInfo']['Address'] = "Adresse";
$l['ContactInfo']['City'] = "Ville";
$l['ContactInfo']['State'] = "Région / État";
$l['ContactInfo']['Country'] = "Pays";
$l['ContactInfo']['Zip'] = "Code Postal";
$l['ContactInfo']['Phone1'] = "Téléphone 1";
$l['ContactInfo']['Phone2'] = "Téléphone 2";
$l['ContactInfo']['HotspotType'] = "Type de Hotspot";
$l['ContactInfo']['CompanyWebsite'] = "Site Web de l'Entreprise";
$l['ContactInfo']['CompanyPhone'] = "Téléphone de l'Entreprise";
$l['ContactInfo']['CompanyEmail'] = "E-mail de l'Entreprise";
$l['ContactInfo']['CompanyContact'] = "Contact de l'Entreprise";

$l['ContactInfo']['PlanName'] = "Nom du Forfait";
$l['ContactInfo']['ContactPerson'] = "Personne de Contact";
$l['ContactInfo']['PaymentMethod'] = "Méthode de Paiement";
$l['ContactInfo']['Cash'] = "Espèces / Cash";
$l['ContactInfo']['CreditCardNumber'] = "Numéro de Carte de Crédit";
$l['ContactInfo']['CreditCardName'] = "Nom sur la Carte de Crédit";
$l['ContactInfo']['CreditCardVerificationNumber'] = "Code de Vérification de la Carte (CVV)";
$l['ContactInfo']['CreditCardType'] = "Type de Carte de Crédit";
$l['ContactInfo']['CreditCardExpiration'] = "Date d'Expiration de la Carte";

/* **********************************************************************************
 * Messages and alerts
 ***********************************************************************************/

$l['messages']['generatedPasswordsExportNotice'] = "Téléchargez maintenant les identifiants générés. Ce téléchargement CSV à usage unique expire après %d minutes et ne contient que les mots de passe générés lors de cette importation.";
$l['messages']['noCheckAttributesForUser'] = "Cet utilisateur n'a aucun attribut de vérification qui lui est associé";
$l['messages']['noReplyAttributesForUser'] = "Cet utilisateur n'a aucun attribut de réponse qui lui est associé";

$l['messages']['noCheckAttributesForGroup'] = "Ce groupe n'a aucun attribut de vérification qui lui est associé";
$l['messages']['noReplyAttributesForGroup'] = "Ce groupe n'a aucun attribut de réponse qui lui est associé";

$l['messages']['nogroupdefinedforuser'] = "Cet utilisateur n'est associé à aucun groupe";
$l['messages']['wouldyouliketocreategroup'] = "Souhaitez-vous en créer un ?";

$l['messages']['missingratetype'] = "erreur : type de tarif manquant pour la suppression";
$l['messages']['missingtype'] = "erreur : type manquant";
$l['messages']['missingcardbank'] = "erreur : cardbank manquant";
$l['messages']['missingrate'] = "erreur : tarif manquant";
$l['messages']['success'] = "succès";
$l['messages']['gisedit1'] = "Bienvenue, vous êtes actuellement en mode Édition";
$l['messages']['gisedit2'] = "Supprimer le marqueur actuel de la carte et de la base de données ?";
$l['messages']['gisedit3'] = "Veuillez saisir le nom du HotSpot";
$l['messages']['gisedit4'] = "Ajouter le marqueur actuel à la base de données ?";
$l['messages']['gisedit5'] = "Veuillez saisir le nom du HotSpot";
$l['messages']['gisedit6'] = "Veuillez saisir l'adresse MAC du Hotspot";

$l['messages']['gismain1'] = "Le code d'enregistrement de l'API Google Maps a été mis à jour avec succès";
$l['messages']['gismain2'] = "erreur : impossible d'ouvrir le fichier en écriture :";
$l['messages']['gismain3'] = "Vérifiez les permissions du fichier. Le fichier doit être accessible en écriture par l'utilisateur/groupe du serveur web";
$l['messages']['gisviewwelcome'] = "Bienvenue dans Enginx Visual Maps";
$l['messages']['oidcnotlinked'] = "Votre identité d'authentification unique (SSO) n'est liée à aucun opérateur daloRADIUS. Demandez à un administrateur de créer ou de mettre à jour votre opérateur avec ce sujet OpenID Connect comme ID externe :";

$l['messages']['loginerror'] = <<<EOF

<h1 class="fs-5">Impossible de se connecter.</h1>
<p>Cela se produit généralement pour l'une des raisons suivantes :
    <ul>
        <li>nom d'utilisateur et/ou mot de passe incorrect ;</li>
        <li>un administrateur est déjà connecté<br>(une seule instance est autorisée) ;</li>
        <li>il semble y avoir plusieurs utilisateurs « administrator » dans la base de données.</li>
    </ul>
</p>
EOF;
$l['messages']['noDataToShow'] = "aucune donnée à afficher";

/* **********************************************************************************
 * Help-page headers
 ***********************************************************************************/

$l['Intro']['configdashboard.php'] = "Paramètres du Tableau de Bord";

$l['Intro']['paymenttypesmain.php'] = "Page des Types de Paiement";
$l['Intro']['paymenttypesdel.php'] = "Supprimer une entrée de type de paiement";
$l['Intro']['paymenttypesedit.php'] = "Modifier les détails du type de paiement";
$l['Intro']['paymenttypesnew.php'] = "Nouvelle entrée de type de paiement";
$l['Intro']['paymenttypeslist.php'] = "Tableau des Types de Paiement";
$l['Intro']['paymentslist.php'] = "Tableau des Paiements";
$l['Intro']['paymentsmain.php'] = "Page des Paiements";
$l['Intro']['paymentsdel.php'] = "Supprimer une entrée de paiement";
$l['Intro']['paymentsedit.php'] = "Modifier les détails du paiement";
$l['Intro']['paymentsnew.php'] = "Nouvelle entrée de paiement";

$l['Intro']['billhistorymain.php'] = "Historique de Facturation";
$l['Intro']['msgerrorpermissions.php'] = "Erreur";

$l['Intro']['repnewusers.php'] = "Liste des Nouveaux Utilisateurs";

$l['Intro']['mngradproxys.php'] = "Gestion des Proxys";
$l['Intro']['mngradproxysnew.php'] = "Nouveau Proxy";
$l['Intro']['mngradproxyslist.php'] = "Lister les Proxys";
$l['Intro']['mngradproxysedit.php'] = "Modifier le Proxy";
$l['Intro']['mngradproxysdel.php'] = "Supprimer le Proxy";

$l['Intro']['mngradrealms.php'] = "Gestion des Domaines (Realms)";
$l['Intro']['mngradrealmsnew.php'] = "Nouveau Domaine (Realm)";
$l['Intro']['mngradrealmslist.php'] = "Lister les Domaines (Realms)";
$l['Intro']['mngradrealmsedit.php'] = "Modifier le Domaine (Realm)";
$l['Intro']['mngradrealmsdel.php'] = "Supprimer le Domaine (Realm)";

$l['Intro']['mngradattributes.php'] = "Gestion des Attributs de Vendeurs";
$l['Intro']['mngradattributeslist.php'] = "Liste des Attributs de Vendeurs";
$l['Intro']['mngradattributesnew.php'] = "Nouveaux Attributs de Vendeurs";
$l['Intro']['mngradattributesedit.php'] = "Modifier les Attributs de Vendeurs";
$l['Intro']['mngradattributessearch.php'] = "Rechercher des Attributs";
$l['Intro']['mngradattributesdel.php'] = "Supprimer les Attributs de Vendeurs";
$l['Intro']['mngradattributesimport.php'] = "Importer un Dictionnaire de Vendeur";
$l['Intro']['mngimportusers.php'] = "Importer des Utilisateurs";

$l['Intro']['acctactive.php'] = "Comptabilité des Sessions Actives";
$l['Intro']['acctall.php'] = "Comptabilité de Tous les Utilisateurs";
$l['Intro']['acctdate.php'] = "Comptabilité Triée par Date";
$l['Intro']['accthotspot.php'] = "Comptabilité Hotspot";
$l['Intro']['acctipaddress.php'] = "Comptabilité par IP";
$l['Intro']['accthotspotcompare.php'] = "Comparaison de Hotspots";
$l['Intro']['acctmain.php'] = "Page de Comptabilité (Accounting)";
$l['Intro']['acctplans.php'] = "Page de Comptabilité des Forfaits";
$l['Intro']['acctnasipaddress.php'] = "Comptabilité par IP du NAS";
$l['Intro']['acctusername.php'] = "Comptabilité par Utilisateur";
$l['Intro']['acctcustom.php'] = "Comptabilité Personnalisée";
$l['Intro']['acctcustomquery.php'] = "Comptabilité par Requête Personnalisée";
$l['Intro']['acctmaintenance.php'] = "Maintenance des Journaux d'Accounting";
$l['Intro']['acctmaintenancecleanup.php'] = "Nettoyage des Connexions Figées";
$l['Intro']['acctmaintenancedelete.php'] = "Suppression des Journaux d'Accounting";

$l['Intro']['billmain.php'] = "Page de Facturation";
$l['Intro']['ratesmain.php'] = "Page de Facturation des Tarifs";
$l['Intro']['billratesdate.php'] = "Comptabilité des Tarifs Prépayés";
$l['Intro']['billratesdel.php'] = "Supprimer une entrée de tarif";
$l['Intro']['billratesedit.php'] = "Modifier les détails du tarif";
$l['Intro']['billrateslist.php'] = "Tableau des Tarifs";
$l['Intro']['billratesnew.php'] = "Nouvelle entrée de tarif";

$l['Intro']['paypalmain.php'] = "Page des Transactions PayPal";
$l['Intro']['billpaypaltransactions.php'] = "Page des Transactions PayPal";

$l['Intro']['billhistoryquery.php'] = "Historique de Facturation";

$l['Intro']['billinvoice.php'] = "Factures de Facturation";
$l['Intro']['billinvoicedel.php'] = "Supprimer une entrée de facture";
$l['Intro']['billinvoiceedit.php'] = "Modifier la Facture";
$l['Intro']['billinvoicelist.php'] = "Lister les Factures";
$l['Intro']['billinvoicereport.php'] = "Rapport des Factures";
$l['Intro']['billinvoicenew.php'] = "Nouvelle Facture";

$l['Intro']['billplans.php'] = "Page des Plans de Facturation";
$l['Intro']['billplansdel.php'] = "Supprimer une entrée de forfait";
$l['Intro']['billplansedit.php'] = "Modifier les détails du forfait";
$l['Intro']['billplanslist.php'] = "Tableau des Forfaits";
$l['Intro']['billplansnew.php'] = "Nouvelle entrée de forfait";

$l['Intro']['billpos.php'] = "Page de Facturation Point de Vente (POS)";
$l['Intro']['billposdel.php'] = "Supprimer l'Utilisateur du Point de Vente";
$l['Intro']['billposedit.php'] = "Modifier l'Utilisateur du Point de Vente";
$l['Intro']['billposlist.php'] = "Lister les Utilisateurs du Point de Vente";
$l['Intro']['billposnew.php'] = "Nouvel Utilisateur du Point de Vente";

$l['Intro']['giseditmap.php'] = "Mode Modification de Carte";
$l['Intro']['gismain.php'] = "Cartographie GIS";
$l['Intro']['gisviewmap.php'] = "Mode Visualisation de Carte";

$l['Intro']['graphmain.php'] = "Graphiques d'Utilisation";
$l['Intro']['graphsalltimetrafficcompare.php'] = "Comparaison du Trafic Total Utilisé";
$l['Intro']['graphsalltimelogins.php'] = "Total des Connexions";
$l['Intro']['graphsloggedusers.php'] = "Utilisateurs Connectés";
$l['Intro']['graphsoveralldownload.php'] = "Téléchargements (Downloads) Utilisateurs";
$l['Intro']['graphsoveralllogins.php'] = "Connexions Utilisateurs";
$l['Intro']['graphsoverallupload.php'] = "Envois (Uploads) Utilisateurs";

$l['Intro']['rephistory.php'] = "Historique des Actions";
$l['Intro']['replastconnect.php'] = "Dernières Tentatives de Connexion";
$l['Intro']['repstatradius.php'] = "Informations sur les Démons (Services)";
$l['Intro']['repstatserver.php'] = "Statut et Informations du Serveur";
$l['Intro']['reponline.php'] = "Liste des Utilisateurs en Ligne";
$l['Intro']['replogssystem.php'] = "Visionneuse du Journal (Log) Système";
$l['Intro']['replogsradius.php'] = "Visionneuse du Journal (Log) FreeRADIUS";
$l['Intro']['replogsdaloradius.php'] = "Visionneuse du Journal (Log) daloRADIUS";
$l['Intro']['replogsboot.php'] = "Visionneuse du Journal (Log) de Démarrage";
$l['Intro']['replogs.php'] = "Journaux d'Activité (Logs)";
$l['Intro']['rephb.php'] = "Signal de Vie (Heartbeat)";
$l['Intro']['rephbdashboard.php'] = "Tableau de Bord des NAS daloRADIUS";
$l['Intro']['repbatch.php'] = "Lots (Batchs)";
$l['Intro']['mngbatchlist.php'] = "Liste des Sessions de Lots";
$l['Intro']['repbatchlist.php'] = "Liste des Utilisateurs du Lot";
$l['Intro']['repbatchdetails.php'] = "Détails du Lot (Batch)";

$l['Intro']['rephsall.php'] = "Liste des Hotspots";
$l['Intro']['repmain.php'] = "Page des Rapports";
$l['Intro']['repstatus.php'] = "Page de Statut";
$l['Intro']['reptopusers.php'] = "Top Utilisateurs";

$l['Intro']['mngbatchdel.php'] = "Supprimer des sessions de lots";

$l['Intro']['mngdel.php'] = "Supprimer l'Utilisateur";
$l['Intro']['mngedit.php'] = "Modifier les Détails de l'Utilisateur";
$l['Intro']['mnglistall.php'] = "Liste des Utilisateurs";
$l['Intro']['mngmain.php'] = "Gestion des Utilisateurs et des Hotspots";
$l['Intro']['mngbatch.php'] = "Création d'utilisateurs en masse (Lots)";
$l['Intro']['mngnew.php'] = "Nouvel Utilisateur";
$l['Intro']['mngnewquick.php'] = "Ajout Rapide d'Utilisateur";
$l['Intro']['mngsearch.php'] = "Recherche d'Utilisateur";

$l['Intro']['mnghsdel.php'] = "Supprimer des Hotspots";
$l['Intro']['mnghsedit.php'] = "Modifier les Détails des Hotspots";
$l['Intro']['mnghslist.php'] = "Lister les Hotspots";
$l['Intro']['mnghsnew.php'] = "Nouveau Hotspot";

$l['Intro']['mngradusergroupdel.php'] = "Supprimer l'Association Utilisateur-Groupe";
$l['Intro']['mngradusergroup.php'] = "Configuration des Groupes Utilisateurs";
$l['Intro']['mngradusergroupnew.php'] = "Nouvelle Association Utilisateur-Groupe";
$l['Intro']['mngradusergrouplist'] = "Associations utilisateur-groupe en base de données";
$l['Intro']['mngradusergrouplistuser'] = "Associations Utilisateur-Groupe en Base de Données";
$l['Intro']['mngradusergroupedit'] = "Modifier l'Association Utilisateur-Groupe pour :";

$l['Intro']['mngradippool.php'] = "Configuration des Pools d'IP";
$l['Intro']['mngradippoolnew.php'] = "Nouveau Pool d'IP";
$l['Intro']['mngradippoollist.php'] = "Lister les Pools d'IP";
$l['Intro']['mngradippooledit.php'] = "Modifier le Pool d'IP";
$l['Intro']['mngradippooldel.php'] = "Supprimer le Pool d'IP";

$l['Intro']['mngradnas.php'] = "Configuration des NAS (Routeurs)";
$l['Intro']['mngradnasnew.php'] = "Nouvel Enregistrement de NAS";
$l['Intro']['mngradnaslist.php'] = "Liste des NAS en Base de Données";
$l['Intro']['mngradnasedit.php'] = "Modifier l'Enregistrement de NAS";
$l['Intro']['mngradnasdel.php'] = "Supprimer l'Enregistrement de NAS";

$l['Intro']['mngradhunt.php'] = "Configuration des HuntGroups";
$l['Intro']['mngradhuntnew.php'] = "Nouvel Enregistrement de HuntGroup";
$l['Intro']['mngradhuntlist.php'] = "Liste des HuntGroups en Base de Données";
$l['Intro']['mngradhuntedit.php'] = "Modifier l'Enregistrement de HuntGroup";
$l['Intro']['mngradhuntdel.php'] = "Supprimer l'Enregistrement de HuntGroup";

$l['Intro']['mngradprofiles.php'] = "Configuration des Profils";
$l['Intro']['mngradprofilesedit.php'] = "Modifier les Profils";
$l['Intro']['mngradprofilesduplicate.php'] = "Dupliquer les Profils";
$l['Intro']['mngradprofilesdel.php'] = "Supprimer les Profils";
$l['Intro']['mngradprofileslist.php'] = "Lister les Profils";
$l['Intro']['mngradprofilesnew.php'] = "Nouveau Profil";




$l['Intro']['configuser.php'] = "Configuration Utilisateur";
$l['Intro']['configmail.php'] = "Configuration de la Messagerie";
$l['Intro']['configcrontab.php'] = "Configuration des Tâches Récurrentes (Cron)";
$l['Intro']['configdb.php'] = "Configuration de la Base de Données";
$l['Intro']['configlang.php'] = "Configuration de la Langue";
$l['Intro']['configlogging.php'] = "Configuration de la Journalisation (Logs)";
$l['Intro']['configinterface.php'] = "Configuration de l'Interface Web";
$l['Intro']['configmainttestuser.php'] = "Tester la Connectivité de l'Utilisateur";
$l['Intro']['configmain.php'] = "Configuration Système";
$l['Intro']['configmaint.php'] = "Maintenance";
$l['Intro']['configmaintdisconnectuser.php'] = "Déconnecter un Utilisateur";
$l['Intro']['configbusiness.php'] = "Détails de l'Entreprise";
$l['Intro']['configbusinessinfo.php'] = "Informations sur l'Entreprise";
$l['Intro']['configbackup.php'] = "Sauvegarde";
$l['Intro']['configbackupcreatebackups.php'] = "Créer des Sauvegardes";
$l['Intro']['configbackupmanagebackups.php'] = "Gérer les Sauvegardes";

$l['Intro']['configoperators.php'] = "Configuration des Opérateurs / Admins";
$l['Intro']['configoperatorsdel.php'] = "Supprimer l'Opérateur / Admin";
$l['Intro']['configoperatorsedit.php'] = "Modifier les Paramètres de l'Opérateur / Admin";
$l['Intro']['configoperatorsnew.php'] = "Nouvel Opérateur / Admin";
$l['Intro']['configoperatorslist.php'] = "Liste des Opérateurs / Admins";

$l['Intro']['login.php'] = "Connexion";

/* **********************************************************************************
 * Help-page content
 ***********************************************************************************/

$l['helpPage']['configdashboard'] = "Paramètres du Tableau de Bord";

$l['helpPage']['repnewusers'] = "Le tableau suivant répertorie les nouveaux utilisateurs créés chaque mois.";

$l['helpPage']['login'] = "";

$l['helpPage']['billpaypaltransactions'] = "Lister toutes les transactions PayPal";
$l['helpPage']['billhistoryquery'] = "Lister tout l'historique de facturation pour un ou plusieurs utilisateurs";

$l['helpPage']['billinvoicereport'] = "";

$l['helpPage']['billinvoicelist'] = "";
$l['helpPage']['billinvoicenew'] = "";
$l['helpPage']['billinvoiceedit'] = "";
$l['helpPage']['billinvoicedel'] = "";

$l['helpPage']['paymenttypeslist'] = "";
$l['helpPage']['paymenttypesnew'] = "";
$l['helpPage']['paymenttypesedit'] = "";
$l['helpPage']['paymenttypesdel'] = "";
$l['helpPage']['paymenttypesdate'] = "";

$l['helpPage']['paymentslist'] = "";
$l['helpPage']['paymentsnew'] = "";
$l['helpPage']['paymentsedit'] = "";
$l['helpPage']['paymentsdel'] = "";
$l['helpPage']['paymentsdate'] = "";

$l['helpPage']['billplanslist'] = "";
$l['helpPage']['billplansnew'] = "";
$l['helpPage']['billplansedit'] = "";
$l['helpPage']['billplansdel'] = "";

$l['helpPage']['billposlist'] = "";
$l['helpPage']['billposnew'] = "";
$l['helpPage']['billposedit'] = "";
$l['helpPage']['billposdel'] = "";

$l['helpPage']['billrateslist'] = "";
$l['helpPage']['billratesnew'] = "";
$l['helpPage']['billratesedit'] = "";
$l['helpPage']['billratesdel'] = "";
$l['helpPage']['billratesdate'] = "";

$l['helpPage']['mngradproxys'] = "";
$l['helpPage']['mngradproxyslist'] = "";
$l['helpPage']['mngradproxysnew'] = "";
$l['helpPage']['mngradproxysedit'] = "";
$l['helpPage']['mngradproxysdel'] = "";

$l['helpPage']['mngradrealms'] = "";
$l['helpPage']['mngradrealmslist'] = "";
$l['helpPage']['mngradrealmsnew'] = "";
$l['helpPage']['mngradrealmsedit'] = "";
$l['helpPage']['mngradrealmsdel'] = "";

$l['helpPage']['mngradattributes'] = "";
$l['helpPage']['mngradattributeslist'] = "";
$l['helpPage']['mngradattributesnew'] = "";
$l['helpPage']['mngradattributesedit'] = "";
$l['helpPage']['mngradattributessearch'] = "";
$l['helpPage']['mngradattributesdel'] = "";
$l['helpPage']['mngradattributesimport'] = "";
$l['helpPage']['mngimportusers'] = <<<EOF
<h1 class="fs-5">Importer des utilisateurs</h1>
<p>Utilisez cette page pour créer plusieurs utilisateurs RADIUS à partir de données au format CSV. Vous pouvez sélectionner le type d'authentification, affecter les utilisateurs importés à des groupes et, éventuellement, les associer à un forfait de facturation.</p>

<h2 class="fs-6">Import par nom d'utilisateur et mot de passe</h2>
<p>Pour <strong>Basé sur le nom d'utilisateur et le mot de passe</strong>, chaque ligne CSV doit contenir au moins ces cinq champs :</p>
<pre><code>username,password,email,firstname,lastname</code></pre>
<p>Des champs optionnels supplémentaires peuvent être ajoutés après les cinq premiers, comme décrit dans le champ Données CSV.</p>

<h2 class="fs-6">Générer le mot de passe</h2>
<p>Réglez <strong>Générer le mot de passe</strong> sur <strong>oui</strong> pour générer un mot de passe aléatoire de 8 caractères lorsque le champ mot de passe d'une ligne CSV est vide. Si un mot de passe est déjà fourni, il est conservé. Lorsque cette option est réglée sur <strong>non</strong>, les lignes sans mot de passe sont rejetées.</p>
<p>Pour demander un mot de passe généré, laissez vide le deuxième champ CSV :</p>
<pre><code>user001,,user001@example.com,John,Doe</code></pre>
<p>Après une importation réussie, utilisez <strong>Télécharger le CSV des mots de passe générés</strong> pour récupérer les identifiants générés lors de cette importation. Les mots de passe fournis dans le CSV d'origine ne sont pas inclus. Le téléchargement n'est disponible qu'une seule fois et expire après cinq minutes.</p>
<p>La valeur générée est stockée selon le type de mot de passe sélectionné. Avec un type de mot de passe haché à sens unique, l'original ne peut plus être récupéré à partir de l'attribut RADIUS stocké. Lorsque la connexion au portail est désactivée, l'original n'est pas copié dans la fiche d'informations de l'utilisateur ; lorsqu'elle est activée, il est également enregistré comme mot de passe de connexion au portail.</p>
EOF;

$l['helpPage']['msgerrorpermissions'] = "Désolé, vous ne disposez pas des permissions nécessaires pour accéder à cette zone.<br>Veuillez contacter l'administrateur système.";

$l['helpPage']['mngradusergroup'] = "";
$l['helpPage']['mngradusergroupdel'] = "Pour supprimer une entrée utilisateur de la base de données, vous devez fournir le nom d'utilisateur du compte";
$l['helpPage']['mngradusergroupnew'] = "";
$l['helpPage']['mngradusergrouplist'] = "";
$l['helpPage']['mngradusergrouplistuser'] = "";
$l['helpPage']['mngradusergroupedit'] = "";

// profiles help pages
$l['helpPage']['mngradprofilesnew'] = <<<EOF
<h2 class="fs-6">Nouveau Profil</h2>
<p>Utilisez cette fonctionnalité pour créer un nouveau profil. Vous devrez spécifier les attributs Reply et Check qui doivent être associés au profil. Une fois le profil créé, il sera disponible pour les utilisateurs du système.</p>
EOF;
$l['helpPage']['mngradprofileslist'] = <<<EOF
<h2 class="fs-6">Lister les Profils</h2>
<p>Cette fonctionnalité vous permet d'afficher la liste de tous les profils disponibles dans le système. Vous pouvez sélectionner un profil pour voir ses détails, le modifier ou le supprimer.</p>
EOF;
$l['helpPage']['mngradprofiles'] = <<<EOF
<h1 class="fs-5">Gestion des Profils</h1>
<p>Les profils sont utilisés pour gérer des ensembles d'attributs Reply et Check pour les utilisateurs.<br>
Essentiellement, un profil est une combinaison d'un Group Reply et d'un Group Check.</p>
EOF;
$l['helpPage']['mngradprofilesedit'] = <<<EOF
<h2 class="fs-6">Modifier le Profil</h2>
<p>Si vous devez apporter des modifications à un profil existant, vous pouvez utiliser cette fonctionnalité. Vous pourrez modifier les attributs Reply et Check associés au profil.</p>
EOF;
$l['helpPage']['mngradprofilesduplicate'] = <<<EOF
<h2 class="fs-6">Dupliquer le Profil</h2>
<p>Cette fonctionnalité vous permet de créer rapidement un nouveau profil basé sur un profil existant.
   Sélectionnez simplement le profil que vous souhaitez dupliquer, indiquez un nouveau nom pour le profil dupliqué et cliquez sur le bouton \"Dupliquer\".
   Le nouveau profil aura les mêmes attributs Reply et Check que le profil d'origine, vous permettant ainsi d'effectuer facilement des ajustements si nécessaire.</p>
EOF;
$l['helpPage']['mngradprofilesdel'] = <<<EOF
<h2 class="fs-6">Supprimer le Profil</h2>
<p>Si vous n'avez plus besoin d'un profil, vous pouvez le supprimer à l'aide de cette fonctionnalité. Attention, la suppression d'un profil supprimera également toutes les associations entre ce profil et les utilisateurs du système.</p>
EOF;

$l['helpPage']['mngradprofiles'] .= $l['helpPage']['mngradprofilesnew'] . $l['helpPage']['mngradprofileslist']
                                  . $l['helpPage']['mngradprofilesedit'] . $l['helpPage']['mngradprofilesduplicate']
                                  . $l['helpPage']['mngradprofilesdel'];







// ip pool help pages
$l['helpPage']['mngradippoolnew'] = <<<EOF
<h2 class="fs-6">Nouveau Pool d'IP</h2>
<p>Ajoutez une nouvelle adresse IP à un Pool d'IP déjà configuré.</p>
EOF;
$l['helpPage']['mngradippoollist'] = <<<EOF
<h2 class="fs-6">Lister les Pools d'IP</h2>
<p>Listez tous les Pools d'IP configurés ainsi que les adresses IP qui leur sont attribuées.</p>
EOF;
$l['helpPage']['mngradippooledit'] = <<<EOF
<h2 class="fs-6">Modifier le Pool d'IP</h2>
<p>Modifiez une adresse IP pour un Pool d'IP déjà configuré.</p>
EOF;
$l['helpPage']['mngradippooldel'] = <<<EOF
<h2 class="fs-6">Supprimer le Pool d'IP</h2>
<p>Supprimez une adresse IP d'un Pool d'IP déjà configuré.</p>
EOF;

$l['helpPage']['mngradippool'] = <<<EOF
<h1 class="fs-5">Gestion des Pools d'IP</h1>
<p>Les pools d'IP sont des groupes d'adresses IP qui peuvent être attribués à divers équipements, machines virtuelles ou applications au sein d'un réseau. La gestion des pools d'IP est importante pour s'assurer que suffisamment d'adresses IP sont disponibles pour tous les équipements qui en ont besoin, tout en évitant l'utilisation d'adresses IP dupliquées ou invalides.</p>
EOF;

$l['helpPage']['mngradippool'] .= $l['helpPage']['mngradippoolnew'] . $l['helpPage']['mngradippoollist']
                                . $l['helpPage']['mngradippooledit'] . $l['helpPage']['mngradippooldel'];

// nas help pages
$l['helpPage']['mngradnas'] = <<<EOF
<h1 class="fs-5">Gestion des NAS</h1>
<p>Un serveur d'accès réseau (NAS) sert de passerelle pour contrôler et sécuriser l'accès à un réseau. Dans un environnement FreeRADIUS, le NAS correspond à l'équipement physique ou virtuel (tel qu'un routeur, un commutateur, une passerelle VPN ou un point d'accès sans fil) qui transmet les requêtes d'authentification, d'autorisation et de comptabilité (accounting) au serveur RADIUS.</p>
<p>La gestion des entrées NAS constitue une exigence de sécurité essentielle. FreeRADIUS doit être explicitement configuré avec l'adresse IP (ou le nom d'hôte) et un secret partagé pour chaque équipement NAS. Sans cette configuration, le serveur RADIUS ignorera silencieusement toute requête entrante provenant de cet équipement.</p>
EOF;
$l['helpPage']['mngradnasdel'] = "Pour supprimer une entrée d'IP/Hôte NAS de la base de données, vous devez fournir l'IP ou le nom d'hôte du compte";
$l['helpPage']['mngradnasnew'] = "Vous pouvez renseigner ci-dessous les détails pour ajouter un nouvel équipement NAS dans la base de données.";
$l['helpPage']['mngradnaslist'] = "";
$l['helpPage']['mngradnasedit'] = "Vous pouvez modifier ci-dessous les détails de l'équipement NAS.";

// huntgroup help pages
$l['helpPage']['mngradhunt'] = <<<EOF
<p>Avant de commencer à travailler avec les HuntGroups, veuillez lire le guide <a href="https://wiki.freeradius.org/guide/SQL-Huntgroup-HOWTO" target="_blank">SQL_Huntgroup_HOWTO</a> sur le wiki officiel de FreeRADIUS.</p>
<p>En particulier :</p>
<p><i>Localisez la section « authorize » dans votre fichier de configuration radiusd.conf ou sites-enabled/default et éditez-la. Tout en haut de la section authorize, juste après le module preprocess, insérez ces lignes :</i></p>
<pre>
update request {
    Huntgroup-Name := "%{sql:select groupname from radhuntgroup where nasipaddress=\"%{NAS-IP-Address}\"}"
}
</pre>
<p><i>Cette opération effectue une recherche dans la table radhuntgroup en utilisant l'adresse IP comme clé pour retourner le nom du groupe de chasse (huntgroup). Elle ajoute ensuite une paire attribut/valeur à la requête, où le nom de l'attribut est Huntgroup-Name et sa valeur correspond à ce qui a été retourné par la requête SQL. Si la requête ne trouve rien, la valeur sera une chaîne vide.</i></p>
EOF;

$l['helpPage']['mngradhuntdel'] = "Pour supprimer une entrée de huntgroup de la base de données, vous devez fournir l'IP/Hôte et l'ID de port du huntgroup";
$l['helpPage']['mngradhuntnew'] = "";
$l['helpPage']['mngradhuntlist'] = "";
$l['helpPage']['mngradhuntedit'] = "";

// hotspots help pages
$l['helpPage']['mnghsdel'] = "Pour supprimer un hotspot de la base de données, vous devez fournir le nom du hotspot<br/>";
$l['helpPage']['mnghsedit'] = "Vous pouvez modifier ci-dessous les détails du hotspot<br/>";
$l['helpPage']['mnghsnew'] = "Vous pouvez renseigner ci-dessous les détails pour ajouter un nouveau hotspot dans la base de données";
$l['helpPage']['mnghslist'] = "Liste de tous les hotspots de la base de données. Vous pouvez utiliser les liens rapides pour modifier ou supprimer un hotspot de la base de données.";

$l['helpPage']['configuser'] = <<<EOF
<h2 class="fs-6">Paramètres Utilisateur</h2>
<p>Choisissez si les mots de passe en texte clair (cleartext) sont autorisés dans la base de données et quels caractères sont permis pour la génération aléatoire des mots de passe et/ou des noms d'utilisateur.</p>
EOF;

$l['helpPage']['configdb_short'] = <<<EOF
<h2 class="fs-6">Paramètres de la Base de Données</h2>
<p>Configurez le moteur de base de données, les paramètres de connexion et les noms des tables si vous n'utilisez pas ceux par défaut.</p>
EOF;

$l['helpPage']['configdb'] = $l['helpPage']['configdb_short'];
$l['helpPage']['configdb'] .= <<<EOF
<h3 class="fs-6">Paramètres Globaux</h3>
<p>Sélectionnez le moteur de stockage de la base de données</p>
<h3 class="fs-6">Paramètres des Tables</h3>
<p>Si vous n'utilisez pas le schéma par défaut de FreeRADIUS, vous pouvez modifier le nom des tables</p>
EOF;

$l['helpPage']['configlang'] = <<<EOF
<h2 class="fs-6">Paramètres de Langue</h2>
<p>Configurez la langue de l'interface.</p>
EOF;

$l['helpPage']['configcrontab'] = <<<EOF
<p>Cette section vous permet de configurer diverses fonctionnalités de surveillance et d'alerte liées aux sessions et au trafic au sein du système.<br>
Elle vous permet d'ajuster des paramètres tels que les intervalles de détection des sessions figées, les paramètres de surveillance des nœuds, les seuils de surveillance du trafic utilisateur et les configurations d'alertes par e-mail. La section est organisée en onglets, chacun se concentrant sur un aspect spécifique des capacités de surveillance et d'alerte du système. En particulier, vous pouvez activer ou désactiver les vérifications, définir des seuils et configurer les destinataires des e-mails pour les alertes. De plus, un onglet permet de visualiser le résultat de la configuration de la crontab du système, offrant un aperçu des tâches planifiées liées à la surveillance et à la maintenance.</p>

<h3 class="fs-6">Sessions figées (Stale)</h3>
<p>L'intervalle (Interval) et le délai de grâce (Grace) sont utilisés pour calculer le seuil de temps. Il est important de s'assurer que le seuil de temps est défini en fonction de l'attribut <strong>Acct-Interim-Interval</strong>, et surtout de veiller à ce qu'il soit supérieur à l'Acct-Interim-Interval pour éviter une déconnexion prématurée de la session.</p>
EOF;

$l['helpPage']['configlogging'] = <<<EOF
<h2 class="fs-6">Formulaire de Configuration daloRADIUS</h2>
<p>Cette section vous permet de configurer les paramètres de journalisation pour daloRADIUS ainsi que d'autres options de logs.</p>
<h2 class="fs-6">Paramètres de Journalisation daloRADIUS</h2>
<ul>
    <li><strong>{$l['all']['PagesLogging']}:</strong> Activez ou désactivez l'enregistrement des visites de pages.</li>
    <li><strong>{$l['all']['QueriesLogging']}:</strong> Activez ou désactivez l'enregistrement des requêtes SQL.</li>
    <li><strong>{$l['all']['ActionsLogging']}:</strong> Activez ou désactivez l'enregistrement des actions, telles que les soumissions de formulaires.</li>
    <li><strong>{$l['all']['LoggingDebugInfo']}:</strong> Activez ou désactivez l'enregistrement des informations de débogage.</li>
    <li><strong>{$l['all']['LoggingDebugOnPages']}:</strong> Activez ou désactivez l'affichage des informations de débogage spécifiquement sur les pages.</li>
    <li><strong>daloRADIUS {$l['all']['FilenameLogging']}:</strong> Spécifiez le chemin absolu du fichier de log.<br>
        Par exemple : <code>/var/log/daloradius/daloradius.log</code></li>
</ul>
<h2 class="fs-6">Autres paramètres de journalisation</h2>
<ul>
    <li><strong>SYSLOG {$l['all']['FilenameLogging']}:</strong> Spécifiez le chemin absolu du fichier de log SYSLOG.<br>
        Par exemple : <code>/var/log/syslog</code></li>
    <li><strong>RADIUSLOG {$l['all']['FilenameLogging']}:</strong> Spécifiez le chemin absolu du fichier de log RADIUSLOG.
        Par exemple : <code>/var/log/freeradius/radius.log</code></li>
    <li><strong>BOOTLOG {$l['all']['FilenameLogging']}:</strong> Spécifiez le chemin absolu du fichier de log BOOTLOG.
        Par exemple : <code>/var/log/boot.log</code></li>
</ul>
EOF;

$l['helpPage']['configinterface'] = <<<EOF
<h2 class="fs-6">Paramètres de l'Interface</h2>
<p>Configurez les paramètres de disposition et le comportement de l'interface graphique.</p>
EOF;

$l['helpPage']['configmail'] = <<<EOF
<h2 class="fs-6">Configuration des Paramètres de Messagerie</h2>
<div id="help-text">
  <div class="help-item">
    <strong>Activé :</strong>
    <p>Choisissez si le client SMTP est activé ou désactivé pour l'envoi d'e-mails.</p>
  </div>

  <div class="help-item">
    <strong>Adresse du Serveur SMTP :</strong>
    <p>Saisissez l'adresse de votre serveur SMTP.<br>C'est le serveur responsable de l'envoi de vos e-mails.</p>
  </div>

  <div class="help-item">
    <strong>Port du Serveur SMTP :</strong>
    <p>Spécifiez le numéro de port utilisé par le serveur SMTP. Le port par défaut est 25.</p>
  </div>

  <div class="help-item">
    <strong>Sécurité SMTP :</strong>
    <p>Sélectionnez le protocole de sécurité pour la connexion SMTP.<br>Choisissez 'none' pour aucune sécurité ou 'tls' pour un chiffrement TLS.</p>
  </div>

  <div class="help-item">
    <strong>Adresse E-mail de l'Expéditeur :</strong>
    <p>Fournissez l'adresse e-mail qui sera utilisée comme expéditeur des messages.</p>
  </div>

  <div class="help-item">
    <strong>Nom de l'Expéditeur :</strong>
    <p>Saisissez le nom associé à l'adresse e-mail de l'expéditeur.<br>Utilisez uniquement des lettres, des chiffres et des espaces.</p>
  </div>

  <div class="help-item">
    <strong>Préfixe du Sujet :</strong>
    <p>Définissez un préfixe pour l'objet des e-mails.<br>Les caractères autorisés incluent les lettres, les chiffres, les espaces et les crochets.</p>
  </div>

  <div class="help-item">
    <strong>Identifiant et Mot de Passe SMTP :</strong>
    <p>Fournissez l'identifiant et le mot de passe pour l'authentification SMTP si nécessaire.<br>Laissez les deux champs vides pour ignorer l'authentification.</p>
  </div>

  <small><strong>Note :</strong> Veillez à cliquer sur « Appliquer » après avoir effectué des modifications pour enregistrer votre configuration.</small>
</div>
EOF;

$l['helpPage']['configmaint'] = <<<EOF
<h1 class="fs-5">Maintenance</h1>
<h6>Tester la Connectivité de l'Utilisateur</h6>
<p>Envoyez une requête d'accès (Access-Request) au serveur RADIUS pour vérifier si les identifiants d'un utilisateur sont valides.</p>
<h6>Déconnecter un Utilisateur</h6>
<p>Envoyez des paquets PoD (Packet of Disconnect) ou CoA (Change of Authority) au serveur NAS (MikroTik) pour déconnecter un utilisateur de force et mettre fin à sa session sur un NAS donné.</p>
EOF;

$l['helpPage']['configmainttestuser'] = <<<EOF
<h1 class="fs-5">Tester la Connectivité de l'Utilisateur</h1>
<p>Envoyez une requête d'accès (Access-Request) au serveur RADIUS pour vérifier si les identifiants d'un utilisateur sont valides.</p>
<p>daloRADIUS utilise l'utilitaire binaire radclient pour exécuter le test et retourne le résultat de la commande une fois celle-ci terminée.</p>
<p>daloRADIUS suppose que le binaire radclient est disponible dans votre variable d'environnement <code>\$PATH</code>. Si ce n'est pas le cas, veuillez apporter les corrections nécessaires dans le fichier <code>library/extensions/maintenance_radclient.php</code>.</p>
<p>Veuillez noter que l'exécution complète du test peut prendre un certain temps (jusqu'à plusieurs secondes [environ 10 à 20 secondes]) en cas d'échecs, car radclient réémettra les paquets.</p>
<p>Dans l'onglet Avancé, il est possible d'ajuster finement les options du test :</p>
<ul>
<li>Timeout - Attendre 'timeout' secondes avant de réessayer (peut être un nombre décimal)</li>
<li>Retries - En cas de délai dépassé, réessayer d'envoyer le paquet 'retries' fois</li>
<li>Count - Envoyer chaque paquet 'count' fois</li>
<li>Requests - Envoyer 'num' paquets en parallèle depuis un fichier</li>
</ul>
EOF;

$l['helpPage']['configmaintdisconnectuser'] = <<<EOF
<h1 class="fs-5">Déconnecter un Utilisateur</h1>
<p>Envoyez des paquets PoD (Packet of Disconnect) ou CoA (Change of Authority) au serveur NAS (MikroTik) pour déconnecter un utilisateur de force et mettre fin à sa session sur un NAS donné.</p>
<p>Pour mettre fin à la session d'un utilisateur, il est nécessaire que le NAS prenne en charge les types de paquets PoD ou CoA. Veuillez consulter la documentation ou le constructeur de votre NAS à ce sujet. De plus, il est requis de connaître les ports du NAS dédiés aux paquets PoD ou CoA ; alors que les NAS les plus récents utilisent le port 3799, d'autres sont configurés pour recevoir ces paquets sur le port 1700.</p>
<p>daloRADIUS utilise l'utilitaire binaire radclient pour exécuter l'action et retourne les résultats de la commande une fois celle-ci terminée.</p>
<p>daloRADIUS suppose que le binaire radclient est disponible dans votre variable d'environnement <code>\$PATH</code>. Si ce n'est pas le cas, veuillez apporter les corrections nécessaires dans le fichier <code>library/extensions/maintenance_radclient.php</code>.</p>
<p>Vaudrez noter que l'exécution complète de l'action peut prendre un certain temps (jusqu'à plusieurs secondes [environ 10 à 20 secondes]) en cas d'échecs, car radclient réémettra les paquets.</p>
<p>Dans l'onglet Avancé, il est possible d'ajuster finement les options de l'action :</p>
<ul>
<li>Timeout - Attendre 'timeout' secondes avant de réessayer (peut être un nombre décimal)</li>
<li>Retries - En cas de délai dépassé, réessayer d'envoyer le paquet 'retries' fois</li>
<li>Count - Envoyer chaque paquet 'count' fois</li>
<li>Requests - Envoyer 'num' paquets en parallèle depuis un fichier</li>
</ul>
EOF;

$l['helpPage']['configoperators'] = <<<EOF
<h1 class="fs-5">Opérateurs</h1>
<p>Configurez les paramètres et le comportement des opérateurs (administrateurs).</p>
EOF;

$l['helpPage']['configoperatorsdel'] = "Pour supprimer un opérateur de la base de données, vous devez fournir son nom d'utilisateur.";
$l['helpPage']['configoperatorsedit'] = "Modifiez les détails de l'utilisateur opérateur ci-dessous";
$l['helpPage']['configoperatorsnew'] = "Vous pouvez renseigner ci-dessous les détails pour ajouter un nouvel utilisateur opérateur dans la base de données";
$l['helpPage']['configoperatorslist'] = "Liste de tous les opérateurs dans la base de données";

$l['helpPage']['configbackup'] = <<<EOF
<h1 class="fs-5">Sauvegarde</h1>
<p>Gérer les sauvegardes de la base de données</p>
EOF;
$l['helpPage']['configbackupcreatebackups'] = "Créer des Sauvegardes";
$l['helpPage']['configbackupmanagebackups'] = "Gérer les Sauvegardes";

$l['helpPage']['configmain'] = <<<EOF

<h1 class="fs-5">Paramètres Globaux</h1>
EOF;
$l['helpPage']['configmain'] .= $l['helpPage']['configuser'] . $l['helpPage']['configdb_short']
                              . $l['helpPage']['configlang'] . $l['helpPage']['configlogging']
                              . $l['helpPage']['configinterface'] . $l['helpPage']['configmail']
                              . $l['helpPage']['configmaint'] . $l['helpPage']['configoperators']
                              . $l['helpPage']['configbackup'];

// graphs help pages
$l['helpPage']['graphsalltimelogins'] = <<<EOF
<h2 class="fs-6">Historique global des connexions / accès</h2>
<p>Génère un graphique montrant le nombre de connexions au serveur sur une période donnée.</p>
EOF;
$l['helpPage']['graphsoveralldownload'] = <<<EOF
<h2 class="fs-6">Statistiques globales de téléchargement (Download)</h2>
<p>Génère un graphique montrant le volume de données téléchargées par un utilisateur spécifique sur une période donnée. Le graphique est accompagné d'un tableau récapitulatif.</p>
EOF;
$l['helpPage']['graphsoverallupload'] = <<<EOF
<h2 class="fs-6">Statistiques globales d'envoi (Upload)</h2>
<p>Génère un graphique montrant le volume de données envoyées par un utilisateur spécifique sur une période donnée. Le graphique est accompagné d'un tableau récapitulatif.</p>
EOF;
$l['helpPage']['graphsoveralllogins'] = <<<EOF
<h2 class="fs-6">Statistiques globales des connexions / accès</h2>
<p>Génère un graphique montrant l'utilisation d'un utilisateur spécifique sur une période donnée. Le graphique affiche le nombre de connexions (ou d'accès au NAS) et est accompagné d'un tableau récapitulatif.</p>
EOF;
$l['helpPage']['graphsalltimetrafficcompare'] = <<<EOF
<h2 class="fs-6">Comparaison globale du trafic</h2>
<p>Génère un graphique comparant le volume de données téléchargées et envoyées sur une période donnée.</p>
EOF;
$l['helpPage']['graphsloggedusers'] = <<<EOF
<h2 class="fs-6">Utilisateurs connectés</h2>
<p>Génère un graphique montrant le nombre d'utilisateurs connectés sur une période spécifiée. Les données peuvent être filtrées par jour, mois et année pour créer un graphique horaire, ou filtrées uniquement par mois et année (sélectionnez « ― » dans le champ du jour) pour représenter graphiquement le nombre minimum et maximum d'utilisateurs connectés au cours du mois sélectionné.</p>
EOF;

$l['helpPage']['graphmain'] = '<h1 class="fs-5">Graphiques</h1>'
                            . $l['helpPage']['graphsoveralllogins'] . $l['helpPage']['graphsoveralldownload']
                            . $l['helpPage']['graphsoverallupload'] . $l['helpPage']['graphsoveralllogins']
                            . $l['helpPage']['graphsalltimetrafficcompare'] . $l['helpPage']['graphsloggedusers'];

$l['helpPage']['rephistory'] = "Liste toutes les activités effectuées sur les éléments de gestion et fournit des informations sur <br/>
la date de création, l'auteur de la création ainsi que l'historique des dates et des auteurs de mise à jour";
$l['helpPage']['replastconnect'] = "Liste toutes les tentatives de connexion au serveur RADIUS, qu'elles soient réussies ou échouées";
$l['helpPage']['replogsboot'] = <<<EOF
Le <strong>{$l['Intro']['replogsboot.php']}</strong> vous permet de surveiller le journal de démarrage du système d'exploitation, ce qui équivaut à exécuter la commande <kbd>dmesg</kbd>.
Vous pouvez personnaliser votre affichage en spécifiant le nombre de lignes et en appliquant des filtres pour affiner les résultats.
EOF;
$l['helpPage']['replogsdaloradius'] = <<<EOF
La <strong>{$l['Intro']['replogsdaloradius.php']}</strong> vous permet de surveiller les journaux d'activité de daloRADIUS.
Personnalisez le nombre de lignes et filtrez les logs par requêtes (queries), notifications (notices), insertions (inserts) ou sélections (selects).
EOF;
$l['helpPage']['replogsradius'] = <<<EOF
La <strong>{$l['Intro']['replogsradius.php']}</strong> vous permet de surveiller les journaux d'événements de freeRADIUS,
avec un nombre de lignes personnalisable et des filtres disponibles pour les types de messages tels que 'Auth', 'Info' ou 'Error'.
EOF;
$l['helpPage']['replogssystem'] = <<<EOF
La <strong>{$l['Intro']['replogssystem.php']}</strong> vous permet de surveiller les journaux système, tels que syslog et messages,
avec un nombre de lignes personnalisable et des filtres optionnels pour affiner votre affichage.
EOF;
$l['helpPage']['rephb'] = "";
$l['helpPage']['rephbdashboard'] = "";
$l['helpPage']['repbatch'] = "";
$l['helpPage']['repbatchlist'] = "";
$l['helpPage']['mngbatchlist'] = "";
$l['helpPage']['mngbatchdel'] = "";
$l['helpPage']['repbatchdetails'] = "Fournit les détails d'un lot spécifique";

$l['helpPage']['replogs'] = <<<EOF
<h1 class="fs-5">Logs</h1>
<p>{$l['helpPage']['replogsdaloradius']}</p>
<p>{$l['helpPage']['replogsradius']}</p>
<p>{$l['helpPage']['replogssystem']}</p>
<p>{$l['helpPage']['replogsboot']}</p>
EOF;

$l['helpPage']['repmain'] = <<<EOF
<h1 class="fs-5">Rapports Généraux</h1>
<h2 class="fs-6">Utilisateurs en Ligne</h2>
<p>Fournit la liste de tous les utilisateurs actuellement en ligne en interrogeant la table d'accounting de la base de données. La vérification cible les utilisateurs n'ayant pas d'heure de fin (AcctStopTime) définie. Il est important de noter que certains de ces utilisateurs peuvent avoir des sessions figées (stale) en raison d'échecs du NAS à envoyer les paquets de fin de comptabilité (accounting-stop). Notez que cet onglet ne sera visible que s'il y a des utilisateurs connectés.</p>
<h2 class="fs-6">Dernières Tentatives de Connexion</h2>
<p>Fournit la liste de toutes les connexions réussies (Access-Accept) et échouées (Access-Reject) des utilisateurs. Ces données sont récupérées depuis la table postauth de la base de données, qui doit être activée dans le fichier de configuration de FreeRADIUS pour permettre la journalisation.</p>
<h2 class="fs-6">Top Utilisateurs</h2>
<p>Fournit la liste des N meilleurs utilisateurs en termes de consommation de bande passante et de temps de session utilisé.</p>
<h1 class="fs-5">Rapports de Sous-Catégories</h1>
<h2 class="fs-6">Journaux (Logs)</h2>
<p>Permet d'accéder au fichier de log de daloRADIUS, au fichier de log de FreeRADIUS, au fichier de log du système et au fichier de log de démarrage.</p>
<h2 class="fs-6">Statut</h2>
<p>Fournit des informations sur l'état du serveur et le statut des composants RADIUS.</p>
EOF;
$l['helpPage']['repstatradius'] = "Fournit des informations générales sur le démon FreeRADIUS et le serveur de base de données MySQL/MariaDB";
$l['helpPage']['repstatserver'] = "Fournit des informations générales sur le serveur lui-même : utilisation du processeur (CPU), processus, temps d'activité (Uptime), utilisation de la mémoire, etc.";
$l['helpPage']['repstatus'] = <<<EOF
<h1 class="fs-5">Statut</h1>
<h2 class="fs-6">Statut du Serveur</h2>
<p>Affiche des informations générales sur le serveur, y compris l'utilisation du processeur (CPU), le nombre de processus en cours d'exécution, le temps d'activité (uptime), l'utilisation de la mémoire, et bien plus encore.</p>
<h2 class="fs-6">Statut RADIUS</h2>
<p>Affiche des informations générales sur le démon FreeRADIUS et le serveur de base de données MySQL.</p>
EOF;
$l['helpPage']['reptopusers'] = "Enregistrements des meilleurs utilisateurs. Ceux listés ci-dessous ont obtenu la plus forte consommation de temps de session ou d'utilisation de bande passante. Liste des utilisateurs de la catégorie : ";
$l['helpPage']['reponline'] = "Le tableau suivant répertorie les utilisateurs qui sont actuellement connectés au système. Il est fort possible qu'il y ait des connexions figées (stale), ce qui signifie que les utilisateurs ont été déconnectés mais que le NAS n'a pas envoyé ou n'a pas pu envoyer de paquet d'accounting STOP au serveur RADIUS.";

$l['helpPage']['mnglistall'] = "Liste des utilisateurs dans la base de données";
$l['helpPage']['mngsearch'] = "Recherche de l'utilisateur : ";
$l['helpPage']['mngnew'] = "Vous pouvez renseigner ci-dessous les détails pour ajouter un nouvel utilisateur dans la base de données<br/>";
$l['helpPage']['mngedit'] = "Modifiez les détails de l'utilisateur ci-dessous.<br/>";
$l['helpPage']['mngdel'] = "Pour supprimer une entrée utilisateur de la base de données, vous devez fournir le nom d'utilisateur du compte<br/>";
$l['helpPage']['mngbatch'] = "Vous pouvez renseigner ci-dessous les détails pour ajouter un nouvel utilisateur dans la base de données.<br/>\nNotez que ces paramètres s'appliqueront à tous les utilisateurs que vous créez.<br/>";
$l['helpPage']['mngnewquick'] = "L'utilisateur/carte suivant est de type prépayé.<br/>\nLa durée spécifiée dans Crédit Temps sera utilisée comme valeur pour les attributs RADIUS Session-Timeout et Max-All-Session";

// accounting section
$l['helpPage']['acctusername'] = <<<EOF
<h2 class="fs-6">Comptabilité Utilisateur</h2>
<p>Fournit des informations de comptabilité (accounting) détaillées pour toutes les sessions de la base de données associées à un utilisateur spécifique.</p>
EOF;

$l['helpPage']['acctdate'] = <<<EOF
<h2 class="fs-6">Comptabilité par Date</h2>
<p>Fournit des informations de comptabilité détaillées pour toutes les sessions comprises entre deux dates spécifiées pour un utilisateur particulier.</p>
EOF;

$l['helpPage']['acctipaddress'] = <<<EOF
<h2 class="fs-6">Comptabilité par IP</h2>
<p>Fournit des informations de comptabilité détaillées pour toutes les sessions provenant d'une adresse IP spécifique.</p>
EOF;

$l['helpPage']['acctnasipaddress'] = <<<EOF
<h2 class="fs-6">Comptabilité NAS</h2>
<p>Fournit des informations de comptabilité détaillées pour toutes les sessions gérées par l'adresse IP d'un NAS spécifique.</p>
EOF;

$l['helpPage']['acctactive'] = <<<EOF
<h2 class="fs-6">Enregistrements de Comptabilité Actifs</h2>
<p>Fournit des informations utiles pour le suivi des utilisateurs actifs ou expirés dans la base de données, tels que les utilisateurs disposant d'un attribut d'expiration ou d'un attribut max-all-session.</p>
EOF;

$l['helpPage']['acctall'] = <<<EOF
<h2 class="fs-6">Tous les Enregistrements de Comptabilité</h2>
<p>Fournit des informations de comptabilité détaillées pour toutes les sessions enregistrées dans la base de données.</p>
EOF;

$l['helpPage']['acctcustom_short'] = <<<EOF
<h1 class="fs-5">Requête Personnalisée</h1>
<p>Fournit la requête personnalisée la plus flexible à exécuter sur la base de données. Vous pouvez ajuster à votre convenance les paramètres de la requête dans la barre latérale gauche.</p>
EOF;

$l['helpPage']['acctcustom'] = <<<EOF

<h2 class="fs-6">Requête personnalisée</h2>
<p>Cette fonctionnalité permet de créer des requêtes hautement personnalisables sur la base de données, afin de permettre aux opérateurs d'adapter précisément la récupération des données à leurs besoins. Vous pouvez ajuster les paramètres de la requête dans la barre latérale gauche afin d'optimiser l'extraction des données.</p>
<h2 class="fs-6">Dates de début et de fin</h2>
<p>Spécifiez les dates de début et de fin afin de récupérer les données sur une période spécifique.</p>
<h2 class="fs-6">Where</h2>
<p>Définissez le champ de la base de données à utiliser pour la recherche, qui agit comme une clé. Vous pouvez choisir entre une correspondance exacte ("égal à") ou une correspondance partielle ("contient") à l'aide de l'opérateur correspondant. Évitez d'utiliser des caractères génériques tels que "*", car la valeur saisie sera automatiquement formatée pour la recherche (par exemple, *valeur* ou %valeur%).</p>
<h2 class="fs-6">Champs de comptabilité de la requête</h2>
<p>Sélectionnez les champs que vous souhaitez inclure dans la liste de résultats.</p>
<h2 class="fs-6">Trier par et type de tri</h2>
<p>Spécifiez le champ selon lequel vous souhaitez trier les résultats et choisissez entre un ordre croissant ou décroissant.</p>
EOF;

$l['helpPage']['acctcustomquery'] = $l['helpPage']['acctcustom'];

$l['helpPage']['acctplans'] = "";
$l['helpPage']['acctmain'] = '<h1 class="fs-5">Comptabilité générale</h1>'
. $l['helpPage']['acctusername'] . $l['helpPage']['acctdate']
. $l['helpPage']['acctipaddress'] . $l['helpPage']['acctnasipaddress']
. $l['helpPage']['acctall'] . $l['helpPage']['acctactive']
. $l['helpPage']['acctcustom_short'] . <<<EOF

<h1 class="fs-5">Hotspots</h1>
<p>Fournit des informations sur les différents hotspots gérés, des comparaisons ainsi que d'autres informations utiles.</p>
EOF;

// accounting hotspot section
$l['helpPage']['accthotspotaccounting'] = <<<EOF
    Fournit des informations complètes sur la comptabilité de toutes les sessions provenant de ce hotspot spécifique.
    Cette liste est calculée en ne répertoriant que les enregistrements de la table radacct dont le champ CalledStationId
    correspond à l'adresse MAC d'un hotspot enregistrée dans la base de données de gestion des hotspots.
EOF;
$l['helpPage']['accthotspotcompare'] = <<<EOF

<h1 class="fs-5">Comparaison des hotspots</h1>
<h2 class="fs-6">Informations de base</h2>
<p>Cette section fournit des informations comptables de base permettant de comparer tous les hotspots actifs trouvés dans la base de données. Les informations comptables suivantes sont incluses :
<ul>
<li>Nom du hotspot : nom du hotspot</li>
<li>Utilisateurs uniques : nombre d'utilisateurs qui se sont connectés uniquement via ce hotspot</li>
<li>Total des connexions : nombre total de connexions effectuées depuis ce hotspot (uniques et non uniques)</li>
<li>Temps moyen : durée moyenne passée par un utilisateur sur ce hotspot</li>
<li>Temps total : durée cumulée passée par l'ensemble des utilisateurs sur ce hotspot</li>
</ul>
</p>
<h2 class="fs-6">Graphiques</h2>
<p>
Cette section fournit des comparaisons graphiques entre les différents hotspots. Les graphiques suivants sont disponibles :
<ul>
<li>Répartition des utilisateurs uniques par hotspot</li>
<li>Répartition des connexions par hotspot</li>
<li>Répartition du temps d'utilisation par hotspot</li>
</ul>
</p>
EOF;
$l['helpPage']['accthotspot'] = <<<EOF
<h1 class="fs-5">Comptabilité des hotspots</h1>
<p>Fournit des informations complètes sur la comptabilité de toutes les sessions provenant de ce hotspot spécifique.</p>
<h1 class="fs-5">Comparaison des hotspots</h1>
<p>Fournit des informations comptables de base permettant de comparer tous les hotspots actifs trouvés dans la base de données. Fournit un graphique présentant les différentes comparaisons effectuées.</p>
EOF;

$l['helpPage']['acctmaintenance'] = <<<EOF

<h2 class="fs-6">Nettoyage des sessions obsolètes</h2>
<p>Des sessions obsolètes peuvent souvent exister lorsque le NAS est incapable de fournir un enregistrement STOP de comptabilité pour la session de l'utilisateur. Cela entraîne la présence d'une session ouverte obsolète dans les enregistrements de comptabilité, ce qui simule un faux utilisateur connecté et peut générer des résultats erronés.</p>
<h2 class="fs-6">Supprimer les enregistrements de comptabilité</h2>
<p>Cette page permet de supprimer des enregistrements de comptabilité de la base de données. Il est recommandé de réserver l'accès à cette page aux administrateurs autorisés, car il peut être imprudent d'effectuer cette opération sans une réflexion approfondie.</p>
EOF;
$l['helpPage']['acctmaintenancecleanup'] = <<<EOF
<h2 class="fs-6">Nettoyage des sessions obsolètes</h2>
<p>Cette fonctionnalité permet de nettoyer les sessions utilisateur obsolètes qui restent actives dans FreeRADIUS (et donc dans daloRADIUS), même lorsque l'utilisateur n'est plus connecté au NAS. Des sessions obsolètes peuvent apparaître lorsque le NAS ne parvient pas à fournir un enregistrement STOP de comptabilité, ce qui entraîne la présence de faux enregistrements d'utilisateurs connectés.</p>
<p>Il existe deux façons de nettoyer les sessions obsolètes :
<ul>
<li>Nettoyage par nom d'utilisateur : cette option va <b>fermer</b> toutes les sessions ouvertes associées à un nom d'utilisateur spécifique dans la base de données FreeRADIUS. Utilisez cette option avec précaution.</li>
<li>Nettoyage par date : cette option va <b>supprimer</b> toutes les sessions ouvertes antérieures à une date spécifiée dans la base de données FreeRADIUS. Utilisez également cette option avec précaution.</li>
</ul>
</p>
EOF;
$l['helpPage']['acctmaintenancedelete'] = "";

$l['helpPage']['giseditmap'] = <<<EOF

<h1 class="fs-5">Mode d'édition de la carte</h1>
<p>Ce mode vous permet d'ajouter ou de supprimer des hotspots en cliquant respectivement sur la carte ou sur l'icône d'un hotspot.</p>
<h2 class="fs-6">Ajouter un hotspot</h2>
<p>Pour ajouter un hotspot, cliquez sur un emplacement libre de la carte. Il vous sera demandé de fournir le nom et l'adresse MAC du hotspot, qui sont des informations essentielles utilisées pour identifier le hotspot dans la table de comptabilité. Assurez-vous de fournir la bonne adresse MAC !</p>
<h2 class="fs-6">Supprimer un hotspot</h2>
<p>Pour supprimer un hotspot, cliquez simplement sur son icône et confirmez sa suppression de la base de données.</p>
EOF;
$l['helpPage']['gisviewmap'] = <<<EOF
<h1 class="fs-5">Mode d'affichage de la carte</h1>
<p>Dans ce mode, vous pouvez parcourir les hotspots représentés sous forme d'icônes sur la carte.</p>
<p>En cliquant sur un hotspot, vous pouvez accéder à des informations plus détaillées le concernant, notamment ses coordonnées de contact et d'autres informations pertinentes.</p>
EOF;

// Open-only maintenance uses new keys so legacy stale-session translations cannot change its meaning.
$l['maintenance'] = [
    'title' => 'Maintenance des sessions ouvertes',
    'history' => 'Supprimer l\'historique de comptabilité (tous les enregistrements)',
    'help' => <<<'HTML'
    <h2 class="fs-6">Avant de commencer</h2><p>Un enregistrement de comptabilité ouvert n'est pas forcément obsolète. Cet outil ne vérifie ni l'activité de l'utilisateur ni la connectivité du NAS.</p><h2 class="fs-6">Actions</h2><ul><li><strong>Fermer les sessions</strong> conserve la consommation enregistrée et marque les lignes sélectionnées comme fermées avec <code>Admin-Reset</code>. Les utilisateurs ne sont pas déconnectés du NAS.</li><li><strong>Supprimer les enregistrements</strong> supprime définitivement les lignes ouvertes sélectionnées ainsi que leurs données de consommation.</li></ul><h2 class="fs-6">Portée et confirmation</h2><p>La correspondance du nom d'utilisateur est exacte, selon la collation de la base de données. Une date correspond aux sessions démarrées strictement avant minuit à cette date, dans le fuseau horaire de la base de données de comptabilité / du serveur.</p><p>Prévisualisez chaque opération avant de la confirmer. Un aperçu contient au maximum 100 lignes, expire après 10 minutes et ne peut être utilisé qu'une seule fois. Les lignes modifiées ou devenues inéligibles sont ignorées.</p>
    HTML,
    'close' => 'Fermer les sessions',
    'delete' => 'Supprimer les enregistrements',
    'details' => 'Détails',
    'openWarning' => 'Les sessions ouvertes peuvent être encore actives.',
    'openHelp' => 'Seuls les enregistrements dont l\'heure d\'arrêt est absente ou à zéro (ancien format) sont éligibles. Aucune détection d\'inactivité n\'est effectuée.',
    'dateHelp' => 'La portée par date signifie que la session a DÉMARRÉ AVANT la date sélectionnée, exclusivement à 00:00:00 dans le fuseau horaire de la base de données de comptabilité / du serveur (et non celui de votre navigateur). Il ne s\'agit pas d\'un seuil de dernière activité.',
    'selectTitle' => 'Sélectionner les sessions',
    'closeSummary' => 'Conserver les données de comptabilité et marquer les sessions sélectionnées comme fermées.',
    'deleteSummary' => 'Supprimer définitivement les enregistrements de comptabilité ouverts sélectionnés.',
    'closeHelp' => 'Les enregistrements sont fermés maintenant avec la cause de fin manuelle Admin-Reset. Les utilisateurs ne sont pas déconnectés du NAS. La durée et les compteurs de trafic enregistrés sont conservés tels quels ; les futures mises à jour de comptabilité ne sont pas garanties.',
    'deleteHelp' => 'La suppression est irréversible. La consommation enregistrée est définitivement supprimée et les rapports ou totaux de consommation peuvent changer. L\'historique des sessions fermées n\'est pas supprimé par cet outil.',
    'scope' => 'Sélectionner la portée',
    'username' => 'Nom d\'utilisateur',
    'date' => 'Début de session avant la date',
    'value' => 'Nom d\'utilisateur ou date (AAAA-MM-JJ)',
    'filterHelp' => 'Modifier ce filtre nécessite un nouvel aperçu.',
    'filterDetails' => 'La correspondance du nom d\'utilisateur suit la collation de la base de données de comptabilité ; la recherche par caractères génériques n\'est pas prise en charge.',
    'preview' => 'Prévisualiser les enregistrements correspondants',
    'previewTitle' => 'Aperçu',
    'previewDetails' => 'Détails de l\'aperçu',
    'count' => '%d enregistrements correspondants au moment du comptage ; %d enregistrements dans cet aperçu. Maximum %d par opération, triés par ID de comptabilité. Seuls les enregistrements affichés peuvent être modifiés. Relancez l\'aperçu pour un autre lot ; le nombre peut changer pendant les mises à jour de comptabilité.',
    'concurrency' => 'La confirmation expire après 10 minutes et est à usage unique. Les enregistrements modifiés par des mises à jour Interim/Stop ou devenus inéligibles sont ignorés. Les nouveaux enregistrements correspondants ne sont jamais ajoutés à cette opération.',
    'id' => 'ID de comptabilité',
    'nas' => 'Adresse du NAS',
    'start' => 'Début de session',
    'activity' => 'Heure de mise à jour enregistrée',
    'seconds' => 'Secondes enregistrées',
    'input' => 'Octets entrants enregistrés',
    'output' => 'Octets sortants enregistrés',
    'activityHelp' => 'L\'heure de mise à jour n\'est affichée que si le schéma de comptabilité fournit acctupdatetime. Les valeurs manquantes sont affichées par un tiret. Ces valeurs de la base de données ne prouvent ni l\'inactivité ni la connectivité du NAS.',
    'closeSelectionOne' => '%d session sélectionnée',
    'closeSelectionMany' => '%d sessions sélectionnées',
    'deleteSelectionOne' => '%d enregistrement sélectionné',
    'deleteSelectionMany' => '%d enregistrements sélectionnés',
    'closeConfirmOne' => 'Fermer %d session',
    'closeConfirmMany' => 'Fermer %d sessions',
    'deleteConfirmOne' => 'Supprimer définitivement %d enregistrement',
    'deleteConfirmMany' => 'Supprimer définitivement %d enregistrements',
    'empty' => 'Aucun enregistrement ouvert correspondant. Rien n\'a été modifié.',
    'result' => '%s : %d réellement affectés, %d enregistrements modifiés ou inéligibles ignorés, %d en échec. Relancez l\'aperçu avant toute autre opération.',
    'invalid' => 'Requête, filtre, jeton CSRF invalide ou confirmation expirée. Rien n\'a été modifié. Créez un nouvel aperçu.',
    'error' => 'Impossible de lire les enregistrements de comptabilité. Aucune opération n\'a été effectuée.',
];

$l['helpPage']['gismain'] = <<<EOF

<p>La <strong>fonctionnalité SIG</strong> fournit une représentation cartographique des emplacements des hotspots à travers le monde.</p>
<p>Lors de l'ajout d'un nouveau hotspot, vous pouvez spécifier sa géolocalisation en fournissant ses coordonnées de latitude et de longitude, qui sont utilisées pour déterminer son emplacement exact sur la carte.</p>
<p>La fonctionnalité SIG propose deux modes de fonctionnement différents :</p>
<ul>
    <li>en mode <strong>Voir la CARTE</strong>, vous pouvez explorer la carte du monde et afficher les emplacements actuels de tous les hotspots présents dans la base de données en cliquant simplement sur leurs icônes ;</li>
    <li>en mode <strong>Modifier la CARTE</strong>, vous pouvez ajouter visuellement de nouveaux hotspots à la carte en cliquant avec le bouton gauche sur n'importe quel emplacement libre, ou supprimer les hotspots existants en cliquant avec le bouton gauche sur leurs icônes.</li>
</ul>
EOF;


// Server Status page (rep-stat-server.php)
$l['serverStatus'] = [
    'refresh' => 'Actualiser',
    'notAvailable' => 'N/D',
    'cpuLoad' => 'Charge CPU',
    'load1m' => '1 min',
    'load5m' => '5 min',
    'load15m' => '15 min',
    'cores' => 'cœurs',
    'core' => 'cœur',
    'statusNormal' => 'Normale',
    'statusElevated' => 'Élevée',
    'statusHigh' => 'Haute',
    'memoryRam' => 'Mémoire (RAM)',
    'available' => 'Disponible',
    'rootDisk' => 'Disque racine (/)',
    'freeOf' => '%s libres sur %s',
    'systemUptime' => 'Temps de fonctionnement du système',
    'systemAndEnvironment' => 'Système et environnement',
    'hostname' => 'Nom d\'hôte',
    'operatingSystem' => 'Système d\'exploitation',
    'kernelAndArch' => 'Noyau / Architecture',
    'processor' => 'Processeur',
    'serverDateTime' => 'Date et heure du serveur',
    'daloVersion' => 'Version de daloRADIUS',
    'phpRuntime' => 'Environnement PHP',
    'webServer' => 'Serveur web',
    'database' => 'Base de données',
    'dbConnected' => 'Connectée',
    'dbUnavailable' => 'Indisponible',
    'dbUptime' => 'temps de fonctionnement',
    'freeradiusDaemon' => 'Démon FreeRADIUS',
    'daemonRunningLocal' => 'En cours d\'exécution (local)',
    'daemonNotDetectedLocal' => 'Non détecté localement',
    'daemonRemoteHint' => 'FreeRADIUS peut s\'exécuter sur un hôte ou un conteneur distinct.',
    'loadAverage' => 'Charge moyenne',
    'memoryBreakdown' => 'Répartition de la mémoire',
    'memUsed' => 'Utilisée',
    'memReclaimable' => 'Récupérable / Cache',
    'memFree' => 'Libre',
    'memAvailable' => 'Disponible',
    'memTotal' => 'Total',
    'swap' => 'Swap',
    'swapNotConfigured' => 'Non configuré',
    'storageFilesystems' => 'Stockage et systèmes de fichiers',
    'mountPoint' => 'Point de montage',
    'fsType' => 'Type',
    'usedTotal' => 'Utilisé / Total',
    'freeSpace' => 'Libre',
    'usage' => 'Utilisation',
    'noStorageData' => 'Aucune information sur les systèmes de fichiers disponible.',
    'networkInterfaces' => 'Interfaces réseau',
    'showVirtualInterfaces' => 'Afficher les interfaces virtuelles (%d)',
    'ifaceName' => 'Interface',
    'ifaceStatus' => 'État',
    'ifaceIpv4' => 'Adresse IPv4',
    'ifaceIpv6' => 'Adresse IPv6',
    'ifaceMac' => 'Adresse MAC',
    'ifaceTraffic' => 'Trafic (RX / TX)',
    'ifaceVirtualBadge' => 'virtuelle',
    'stateUp' => 'UP',
    'stateDown' => 'DOWN',
    'stateUnknown' => 'INCONNU',
    'noNetworkInterfaces' => 'Aucune interface réseau détectée.',
];
