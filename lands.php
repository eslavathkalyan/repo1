<?php 
include 'includes/config.php';
include 'includes/header.php'; 

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_land'])) {
        // Add new land
        $stmt = $pdo->prepare("INSERT INTO lands (farmer_id, survey_no, area, area_unit, soil_type, irrigation_type, ownership_type, geo_coordinates) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['farmer_id'],
            $_POST['survey_no'],
            $_POST['area'],
            $_POST['area_unit'],
            $_POST['soil_type'],
            $_POST['irrigation_type'],
            $_POST['ownership_type'],
            $_POST['geo_coordinates']
        ]);
        $success = "Land record added successfully!";
    } elseif (isset($_POST['update_land'])) {
        // Update land
        $stmt = $pdo->prepare("UPDATE lands SET farmer_id=?, survey_no=?, area=?, area_unit=?, soil_type=?, irrigation_type=?, ownership_type=?, geo_coordinates=? WHERE id=?");
        $stmt->execute([
            $_POST['farmer_id'],
            $_POST['survey_no'],
            $_POST['area'],
            $_POST['area_unit'],
            $_POST['soil_type'],
            $_POST['irrigation_type'],
            $_POST['ownership_type'],
            $_POST['geo_coordinates'],
            $_POST['id']
        ]);
        $success = "Land record updated successfully!";
    } elseif (isset($_GET['delete'])) {
        // Delete land
        $stmt = $pdo->prepare("DELETE FROM lands WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        $success = "Land record deleted successfully!";
    }
}

// Fetch all lands with farmer names
$query = "SELECT l.*, f.name as farmer_name FROM lands l JOIN farmers f ON l.farmer_id = f.id ORDER BY f.name";
if (isset($_GET['farmer_id'])) {
    $query = "SELECT l.*, f.name as farmer_name FROM lands l JOIN farmers f ON l.farmer_id = f.id WHERE l.farmer_id = ? ORDER BY f.name";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$_GET['farmer_id']]);
    $lands = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $lands = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch all farmers for dropdown
$farmers = $pdo->query("SELECT id, name FROM farmers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch land for editing
$edit_land = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM lands WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_land = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-green-700">Land Management</h2>
    <button onclick="document.getElementById('addLandModal').classList.remove('hidden')" 
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        <i class="fas fa-plus mr-2"></i>Add Land
    </button>
</div>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Farmer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Survey No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Soil Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($lands as $land): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo $land['id']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($land['farmer_name']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($land['survey_no']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo $land['area'] . ' ' . $land['area_unit']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($land['soil_type']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="lands.php?edit=<?php echo $land['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="lands.php?delete=<?php echo $land['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Land Modal -->
<div id="addLandModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold"><?php echo isset($edit_land) ? 'Edit Land Record' : 'Add New Land Record'; ?></h3>
            <button onclick="document.getElementById('addLandModal').classList.add('hidden')" class="text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST">
            <?php if (isset($edit_land)): ?>
                <input type="hidden" name="id" value="<?php echo $edit_land['id']; ?>">
            <?php endif; ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="farmer_id">Farmer</label>
                <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                        id="farmer_id" name="farmer_id" required>
                    <option value="">Select Farmer</option>
                    <?php foreach ($farmers as $farmer): ?>
                        <option value="<?php echo $farmer['id']; ?>" 
                            <?php echo (isset($edit_land) && $edit_land['farmer_id'] == $farmer['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($farmer['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="survey_no">Survey Number</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="survey_no" name="survey_no" type="text" placeholder="Survey Number" 
                           value="<?php echo isset($edit_land) ? htmlspecialchars($edit_land['survey_no']) : ''; ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="area">Area</label>
                    <div class="flex">
                        <input class="shadow appearance-none border rounded-l w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                               id="area" name="area" type="number" step="0.01" placeholder="Area" 
                               value="<?php echo isset($edit_land) ? $edit_land['area'] : ''; ?>" required>
                        <select class="shadow appearance-none border rounded-r w-24 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                name="area_unit">
                            <option value="acres" <?php echo (isset($edit_land) && $edit_land['area_unit'] == 'acres') ? 'selected' : ''; ?>>acres</option>
                            <option value="hectares" <?php echo (isset($edit_land) && $edit_land['area_unit'] == 'hectares') ? 'selected' : ''; ?>>hectares</option>
                            <