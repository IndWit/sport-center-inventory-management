<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Center Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .welcome-container {
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        
        .logo {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            padding: 15px 30px;
            margin: 10px;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .feature {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .feature i {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="logo">
            <i class="fas fa-dumbbell"></i>
        </div>
        <h1 class="mb-4">Sports Center Inventory Management</h1>
        <p class="text-muted mb-4">Efficiently manage your sports equipment and inventory with our comprehensive management system.</p>
        
        <div class="mb-4">
            <a href="{{ route('login') }}" class="btn-custom">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </a>
            <a href="{{ route('register') }}" class="btn-custom">
                <i class="fas fa-user-plus me-2"></i>Register
            </a>
        </div>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-boxes"></i>
                <h6>Inventory Tracking</h6>
                <p class="small text-muted">Track all your sports equipment</p>
            </div>
            <div class="feature">
                <i class="fas fa-chart-bar"></i>
                <h6>Reports & Analytics</h6>
                <p class="small text-muted">Generate detailed reports</p>
            </div>
            <div class="feature">
                <i class="fas fa-users"></i>
                <h6>User Management</h6>
                <p class="small text-muted">Role-based access control</p>
            </div>
        </div>
        
        <div class="mt-4">
            <small class="text-muted">
                Demo Accounts:<br>
                <strong>Admin:</strong> admin@sportscenter.com / password<br>
                <strong>Manager:</strong> manager@sportscenter.com / password<br>
                <strong>Staff:</strong> staff@sportscenter.com / password
            </small>
        </div>
    </div>
</body>
</html>