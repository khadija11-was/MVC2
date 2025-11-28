<?php 

// Chargement des données
require 'Model.php'; 
$billets = getBillets(); 

// Affichage 
require 'viewAcceuil.php';