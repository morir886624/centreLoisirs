<?php

include(__DIR__. "/../../config/connexionBdd.php"); 

include(__DIR__. "/../models/model_adherents.php");

$listAdherent = afficherListAdherents($connexion);
include (__DIR__. '/../views/adherents.php');