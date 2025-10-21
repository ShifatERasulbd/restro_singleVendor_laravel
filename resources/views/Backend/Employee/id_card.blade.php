<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee ID Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        .id-card {
            width: 350px;
            height: 220px;
            background-color: #4a90e2;
            border: 2px solid #333;
            margin: 20px auto;
            position: relative;
            color: white;
        }
        .header {
            background-color: #357abd;
            padding: 10px 20px;
            text-align: center;
            border-bottom: 1px solid #fff;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
        }
        .content {
            padding: 15px 20px;
        }
        .photo-section {
            width: 70px;
            height: 70px;
            background-color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 70px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            border: 2px solid #fff;
            float: left;
            margin-right: 15px;
        }
        .info-section {
            float: left;
            width: 200px;
        }
        .info-item {
            margin-bottom: 3px;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
        }
        .info-value {
            margin-left: 5px;
        }
        .employee-id {
            position: absolute;
            top: 10px;
            right: 15px;
            background-color: #fff;
            color: #333;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #333;
            padding: 8px 20px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="id-card">
        <div class="employee-id">{{ $employee->employee_id }}</div>
        <div class="header">
            <h2>Restro Employee</h2>
            <p>ID Card</p>
        </div>
        <div class="content">
            <div class="photo-section">
                {{ strtoupper(substr($employee->name, 0, 1)) }}
            </div>
            <div class="info-section">
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $employee->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Position:</span>
                    <span class="info-value">{{ $employee->position }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $employee->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $employee->phone ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Hire Date:</span>
                    <span class="info-value">{{ $employee->hire_date->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
        <div class="footer">
            Valid until further notice • Contact Admin for updates
        </div>
    </div>
</body>
</html>
