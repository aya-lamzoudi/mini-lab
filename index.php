<?php
 include "./config/database.php";
 
//  $produits=$pdo->query("SELECT * FROM produits ORDER BY nom")->fetchAll();
 $recherch=$_GET["recherche"]?? "";
 $categorie=$_GET["categorie"]??"";
 $prix_max=$_GET["prix_max"]??"";
 $tri=$_GET["tri"]?? "nom";

 $condition = [];
$parametre = [];
$sql="";
//  $produits=$pdo->query("SELECT * FROM produits ORDER BY nom")->fetchAll();
   $sql="SELECT * FROM produits";
  if(!empty(trim($recherch))){
    $condition[]='nom LIKE :nom';
    $parametre[':nom']= '%'. $recherch .'%';
 
  }
  if(!empty($categorie)){
    $condition[]="categorie = :categorie";
    $parametre[":categorie"]= $categorie;
  }
  if($prix_max !== '' && is_numeric($prix_max) && $prix_max >= 0){
  $condition[]="prix <= :prix_max";
  $parametre[":prix_max"]= $prix_max;

  }
//   $condition[]="tri <= :tri";
//   $parametre[":tri"]=$tri;
  if(COUNT($condition)>0){
    $sql.=" WHERE " . implode(" AND ",$condition);
  }
  $tris = [
    "nom" => "nom",
    "prix" => "prix",
    "stock" => "stock"
];

$tri = $tris[$tri] ?? "nom";

$sql .= " ORDER BY " . $tri;
  
  
    $stmt = $pdo->prepare($sql);

    $stmt->execute($parametre);

    $produits = $stmt->fetchAll();
//   $produits=$pdo->prepare($sql)->execute($parametre);
 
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
            <td><?= number_format($produit["prix"],2)  ?></td>
            <td><?=$produit["stock"]?> DH 
            <?php if((int)$produit["stock"]==0): ?>
            <?= htmlspecialchars(" repture")?>
            <?php endif;?>
        </td>
            
        </tr>
        <?php endforeach;?>  
    </table>


<script src="https://cdn.tailwindcss.com"></script>


 
<form action="index.php" method="GET"
    class="bg-white p-6 rounded-2xl shadow-md border border-gray-200 space-y-5">

    <h2 class="text-xl font-bold text-green-800">
        🔍 Filtres de recherche
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Recherche -->
        <div>
            <label for="recherche"
                class="block text-sm font-semibold text-gray-700 mb-2">
                Nom du produit
            </label>

            <input type="text"
                name="recherche"
                id="recherche"
                placeholder="Ex: Thé vert"
                value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>"
                class="w-full border border-gray-300 rounded-lg px-4 py-3
                focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <!-- Catégorie -->
        <div>
            <label for="categorie"
                class="block text-sm font-semibold text-gray-700 mb-2">
                Catégorie
            </label>

            <select name="categorie" id="categorie"
                class="w-full border border-gray-300 rounded-lg px-4 py-3
                focus:outline-none focus:ring-2 focus:ring-green-500">

                <option value="">Toutes les catégories</option>
                <option value="epicerie">Épicerie</option>
                <option value="boissons">Boissons</option>
                <option value="frais">Frais</option>
                <option value="hygiene">Hygiène</option>

            </select>
        </div>

        <!-- Prix maximum -->
        <div>
            <label for="prix_max"
                class="block text-sm font-semibold text-gray-700 mb-2">
                Prix maximum (DH)
            </label>

            <input type="number"
                name="prix_max"
                id="prix_max"
                step="0.01"
                min="0"
                placeholder="Ex: 20"
                value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>"
                class="w-full border border-gray-300 rounded-lg px-4 py-3
                focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <!-- Tri -->
        <div>
            <label for="tri"
                class="block text-sm font-semibold text-gray-700 mb-2">
                Trier par
            </label>

            <select name="tri" id="tri"
                class="w-full border border-gray-300 rounded-lg px-4 py-3
                focus:outline-none focus:ring-2 focus:ring-green-500">

                <option value="nom">Nom</option>
                <option value="prix">Prix</option>
                <option value="stock">Stock</option>

            </select>
        </div>

    </div>

    <!-- Rupture -->
    <div class="flex items-center gap-3">
        <input type="checkbox"
            name="rupture"
            id="rupture"
            value="1"
            <?= isset($_GET['rupture']) ? 'checked' : '' ?>
            class="w-5 h-5 accent-green-600">

        <label for="rupture" class="text-gray-700 font-medium">
            Afficher uniquement les produits en rupture
        </label>
    </div>

    <!-- Boutons -->
    <div class="flex gap-3">

        <button type="submit"
            class="bg-green-700 hover:bg-green-800 text-white
            font-semibold px-6 py-3 rounded-lg transition">
            🔍 Filtrer
        </button>

        <a href="index.php"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700
            font-semibold px-6 py-3 rounded-lg transition">
            Réinitialiser
        </a>

    </div>

</form>
