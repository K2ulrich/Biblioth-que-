<?php
/**
 * deconnexion.php
 * Termine la session du lecteur (ou de l'administrateur) en cours.
 */
require_once __DIR__ . '/../includes/init.php';

deconnecterUtilisateur();

session_start();
ajouterMessageFlash('info', 'Vous avez été déconnecté.');
redirigerVers(BASE_URL . '/index.php');
