<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Records</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 40px; }
        main { max-width: 900px; margin: auto; background: white; padding: 24px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #eef2f6; }
    </style>
</head>
<body>
    <main>
        <h1>Customer Records</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>