<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Menu Authentication Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Main Menu Authentication - Test Status</h1>
        
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                Main Menu Bar - Updated Successfully
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Authentication Features -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-3">Authentication Features Added:</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Login button links to <code>auth/login.php</code></span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Registration button links to <code>auth/register.php</code></span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>User session detection</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Welcome message for logged-in users</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Logout functionality</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Navigation Features -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-3">Navigation Features Added:</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Merge PDF tool link</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Split PDF tool link</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Compress PDF tool link</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Convert PDF tool link</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Updated mega menu links</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Code Changes Summary -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-code mr-2"></i>
                Code Changes Made
            </h3>
            
            <div class="space-y-4 text-blue-700">
                <div>
                    <h4 class="font-medium mb-2">1. PHP Session Management:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code><?php echo htmlspecialchars('<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION[\'user_id\']);
$user = null;

if ($isLoggedIn) {
    // Try to get user info if database is available
    try {
        require_once \'config/config.php\';
        require_once \'includes/Database.php\';
        
        $db = new Database();
        $stmt = $db->getConnection()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION[\'user_id\']]);
        $user = $stmt->fetch();
    } catch (Exception $e) {
        // Database not available, continue without user data
        error_log("Database error in index.php: " . $e->getMessage());
    }
}
?>'); ?></code></pre>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">2. Dynamic Authentication Buttons:</h4>
                    <pre class="bg-blue-100 p-3 rounded text-xs overflow-x-auto"><code><?php echo htmlspecialchars('<?php if ($isLoggedIn): ?>
    <div class="flex items-center space-x-3">
        <span class="text-sm text-gray-700">Hello, <?php echo htmlspecialchars($user[\'name\'] ?? \'User\'); ?></span>
        <a href="auth/logout.php" class="text-gray-700 hover:text-red-500 text-sm">Logout</a>
    </div>
<?php else: ?>
    <a href="auth/login.php" class="text-gray-700 hover:text-red-500 text-sm">Log in</a>
    <a href="auth/register.php" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600">Sign up</a>
<?php endif; ?>'); ?></code></pre>
                </div>
            </div>
        </div>
        
        <!-- Testing Instructions -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-green-800 mb-4">
                <i class="fas fa-play-circle mr-2"></i>
                How to Test
            </h3>
            
            <div class="space-y-4 text-green-700">
                <div>
                    <h4 class="font-medium mb-2">1. Test Main Menu:</h4>
                    <p>Go to <a href="index.php" class="underline font-medium">index.php</a> and check the top navigation bar.</p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">2. Test Login Link:</h4>
                    <p>Click the "Log in" button - should redirect to <code>auth/login.php</code></p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">3. Test Registration Link:</h4>
                    <p>Click the "Sign up" button - should redirect to <code>auth/register.php</code></p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">4. Test After Login:</h4>
                    <p>After logging in, the menu should show "Hello, [Name]" and "Logout" link</p>
                </div>
                
                <div>
                    <h4 class="font-medium mb-2">5. Test Tool Links:</h4>
                    <p>All PDF tool links should now point to their respective pages in the <code>tools/</code> directory</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="mt-8 text-center">
            <div class="space-x-4">
                <a href="index.php" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600">
                    <i class="fas fa-home mr-2"></i>
                    Test Main Page
                </a>
                <a href="auth/login.php" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Test Login Form
                </a>
                <a href="auth/register.php" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">
                    <i class="fas fa-user-plus mr-2"></i>
                    Test Registration Form
                </a>
                <a href="tools/merge-pdf.php" class="bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600">
                    <i class="fas fa-object-group mr-2"></i>
                    Test Merge Tool
                </a>
            </div>
        </div>
    </div>
</body>
</html>
