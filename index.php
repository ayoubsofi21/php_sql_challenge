<?php 
try {
    $pdo=new pdo("mysql:host=localhost;dbname=shop","root","");
    // echo"connected with successfully";
    $sql="select users.id,users.name,count(*) as total_orders,sum(orders.amount) as total_amount from users join orders on users.id=orders.user_id group by users.name";
    $stmt=$pdo->query($sql);
    $results=$stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch(PDOException $e) {
    echo"error : ". $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Tableau Tailwind</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <!-- Votre tableau Tailwind -->
    <div class="max-w-4xl mx-auto overflow-x-auto rounded-lg border border-gray-200 shadow-sm bg-white">
      <table class="w-full border-collapse text-left text-sm text-gray-500">
        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
          <tr>
            <th scope="col" class="px-6 py-4">User ID</th>
            <th scope="col" class="px-6 py-4">Name</th>
            <th scope="col" class="px-6 py-4">Total Orders</th>
            <th scope="col" class="px-6 py-4">Total Amount</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 font-medium text-gray-900">
            <?php foreach($results as $result) { ?>
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo $result->id ;?></td>
            <td class="px-6 py-4 whitespace-nowrap font-semibold"><?php echo $result->name; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo $result->total_orders; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold"><?php echo $result->total_amount ;?></td>
          </tr>
          <?php }?>
        </tbody>
      </table>
    </div>

</body>
</html>


<?php 
    $sql="select products.name,order_items.order_id,order_items.quantity from products join order_items on products.id=order_items.product_id";
    $stmt=$pdo->query($sql);
    $results=$stmt->fetchAll(PDO::FETCH_OBJ);
?>


<div class="max-w-4xl mx-auto overflow-x-auto rounded-lg border border-gray-200 shadow-sm bg-white">
      <table class="w-full border-collapse text-left text-sm text-gray-500">
        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
          <tr>
            <th scope="col" class="px-6 py-4">Name</th>
            <th scope="col" class="px-6 py-4">order_id</th>
            <th scope="col" class="px-6 py-4">quantity</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 font-medium text-gray-900">
            <?php foreach($results as $result) { ?>
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 whitespace-nowrap font-semibold"><?php echo $result->name; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo $result->order_id; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-green-600 font-semibold"><?php echo $result->quantity ;?></td>
          </tr>
          <?php }?>
        </tbody>
      </table>
    </div>
