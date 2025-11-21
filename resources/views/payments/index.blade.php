<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mpesa Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    <div class="max-w-6xl mx-auto p-4 flex flex-col gap-4">
        <h1 class="text-3xl font-serif justify-center">Payment</h1>
        <form action="{{ route('initiatePayment') }}" method="POST">
            @csrf
            <div>
                <label for="amount">Amount:</label> <br>
                <input class="border-2 border-gray-200 focus-ring-dark mb-5" type="number" id="amount" name="amount" required>
            </div>
            
            <div>
                <label for="phone">Phone Number:</label> <br>
                <input class="border-2 border-gray-200 focus-ring-dark mb-5" type="text" id="phoneNumber" name="phone" required>
            </div>
            
            <div class="flex gap-7">
                <a href="#" class="hover:text-red-400">Cancel</a>
                <button type="submit" class="hover:text-green-500">Pay with Mpesa</button>
            </div>
    </div>
</body>
</html>