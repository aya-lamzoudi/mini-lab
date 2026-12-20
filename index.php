<?php
 include "./config/database.php";
 
 $produits=$pdo->query("SELECT * FROM produits ORDER BY nom")->fetchAll();

?>

<table>
    <tr> 
        <th>nom</th>
        <th>categorie</th>
        <th>prix</th>
        <th>stock</th>
     </tr>
     <?php  foreach($produits as $produit): ?>
      <tr>
        <td><?= htmlspecialchars($produit["nom"])  ?></td>
        <td><?= htmlspecialchars($produit["categorie"])?></td>
        <td><?= number_format($produit["prix"],2); 
    //  if( $produit["prix"]==0) htmlspecialchars(<p>« Rupture »<p>) ;
         ?></td>
        <td><?=$produit["stock"]?></td>
        
      </tr>
     <?php endforeach;?>  
</table>