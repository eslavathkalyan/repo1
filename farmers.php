<?php 
include 'includes/config.php';
include 'includes/header.php'; 

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_farmer'])) {
        // Add new farmer
        $stmt = $pdo->prepare("INSERT INTO farmers (name, aadhaar, phone, address, district, taluk, village, gender, dob, caste, family_size) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['aadhaar'],
            $_POST['phone'],
            $_POST['address'],
            $_POST['district'],
            $_POST['taluk'],
            $_POST['village'],
            $_POST['gender'],
            $_POST['dob'],
            $_POST['caste'],
            $_POST['family_size']
        ]);
        $success = "Farmer added successfully!";
    } elseif (isset($_POST['update_farmer'])) {
        // Update farmer
        $stmt = $pdo->prepare("UPDATE farmers SET name=?, aadhaar=?, phone=?, address=?, district=?, taluk=?, village=?, gender=?, dob=?, caste=?, family_size=? WHERE id=?");
        $stmt->execute([
            $_POST['name'],
            $_POST['aadhaar'],
            $_POST['phone'],
            $_POST['address'],
            $_POST['district'],
            $_POST['taluk'],
            $_POST['village'],
            $_POST['gender'],
            $_POST['dob'],
            $_POST['caste'],
            $_POST['family_size'],
            $_POST['id']
        ]);
        $success = "Farmer updated successfully!";
    } elseif (isset($_GET['delete'])) {
        // Delete farmer
        $stmt = $pdo->prepare("DELETE FROM farmers WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        $success = "Farmer deleted successfully!";
    }
}

// Fetch all farmers
$farmers = $pdo->query("SELECT * FROM farmers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Fetch farmer for editing
$edit_farmer = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM farmers WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_farmer = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-green-700">Farmer Management</h2>
    <button onclick="document.getElementById('addFarmerModal').classList.remove('hidden')" 
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        <i class="fas fa-plus mr-2"></i>Add Farmer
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aadhaar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Village</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($farmers as $farmer): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo $farmer['id']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($farmer['name']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($farmer['aadhaar']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($farmer['phone']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($farmer['village']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="farmers.php?edit=<?php echo $farmer['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="farmers.php?delete=<?php echo $farmer['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                        <a href="lands.php?farmer_id=<?php echo $farmer['id']; ?>" class="text-green-600 hover:text-green-900 ml-3">
                            <i class="fas fa-landmark"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Farmer Modal -->
<div id="addFarmerModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold"><?php echo isset($edit_farmer) ? 'Edit Farmer' : 'Add New Farmer'; ?></h3>
            <button onclick="document.getElementById('addFarmerModal').classList.add('hidden')" class="text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST">
            <?php if (isset($edit_farmer)): ?>
                <input type="hidden" name="id" value="<?php echo $edit_farmer['id']; ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Full Name</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="name" name="name" type="text" placeholder="Full Name" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['name']) : ''; ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="aadhaar">Aadhaar Number</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="aadhaar" name="aadhaar" type="text" placeholder="Aadhaar Number" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['aadhaar']) : ''; ?>" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Phone Number</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="phone" name="phone" type="tel" placeholder="Phone Number" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['phone']) : ''; ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="dob">Date of Birth</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="dob" name="dob" type="date" 
                           value="<?php echo isset($edit_farmer) ? $edit_farmer['dob'] : ''; ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="address">Address</label>
                <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                          id="address" name="address" rows="2" placeholder="Full Address" required><?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['address']) : ''; ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="district">District</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="district" name="district" type="text" placeholder="District" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['district']) : ''; ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="taluk">Taluk</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="taluk" name="taluk" type="text" placeholder="Taluk" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['taluk']) : ''; ?>" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="village">Village</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="village" name="village" type="text" placeholder="Village" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['village']) : ''; ?>" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="gender">Gender</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                            id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo (isset($edit_farmer) && $edit_farmer['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo (isset($edit_farmer) && $edit_farmer['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo (isset($edit_farmer) && $edit_farmer['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="caste">Caste</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="caste" name="caste" type="text" placeholder="Caste" 
                           value="<?php echo isset($edit_farmer) ? htmlspecialchars($edit_farmer['caste']) : ''; ?>">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="family_size">Family Size</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           id="family_size" name="family_size" type="number" placeholder="Family Size" 
                           value="<?php echo isset($edit_farmer) ? $edit_farmer['family_size'] : ''; ?>">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="document.getElementById('addFarmerModal').classList.add('hidden')" 
                        class="bg-gray-500 text-white px-4 py-2 rounded mr-2 hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" name="<?php echo isset($edit_farmer) ? 'update_farmer' : 'add_farmer'; ?>" 
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    <?php echo isset($edit_farmer) ? 'Update Farmer' : 'Add Farmer'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (isset($edit_farmer)): ?>
    <script>
        document.getElementById('addFarmerModal').classList.remove('hidden');
    </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>