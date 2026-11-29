<?php
session_start();
session_destroy();
echo "Toutes les sessions ont été nettoyées. <a href='login.php'>Retour au login</a>";