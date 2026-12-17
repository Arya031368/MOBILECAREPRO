
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Repair | MobileCare Pro</title>

    <!-- Existing CSS preserved -->
    <link rel="stylesheet" href="style.css">

    <!-- Styling only for the tracking section -->
    <style>
        .tracking-card {
            box-sizing: border-box;
            width: calc(100% - 32px);
            max-width: 520px;
            margin: 60px auto;
            padding: 30px;
            background: #151515;
            border: 1px solid #333;
            border-radius: 16px;
            color: #f5f5f5;
        }

        .tracking-card h1 {
            color: #fff;
            margin-top: 0;
            margin-bottom: 12px;
        }

        .tracking-card p {
            color: #ccc;
            line-height: 1.6;
        }

        .tracking-card label {
            display: block;
            margin-top: 20px;
            color: #eee;
        }

        .tracking-card input,
        .tracking-card button {
            box-sizing: border-box;
            width: 100%;
            padding: 14px;
            margin-top: 12px;
            border-radius: 8px;
            font-size: 16px;
        }

        .tracking-card input {
            background: #222;
            color: #fff;
            border: 1px solid #555;
        }

        .tracking-card input:focus {
            outline: 2px solid #00bcd4;
            outline-offset: 2px;
        }

        .tracking-card button {
            background: #00bcd4;
            color: #000;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        .tracking-card button:hover {
            background: #00a5bb;
        }

        .tracking-card button:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        #result {
            margin-top: 20px;
            padding: 14px;
            background: #202020;
            border-radius: 8px;
            white-space: pre-line;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        #result:empty {
            display: none;
        }

        @media (max-width: 480px) {
            .tracking-card {
                margin: 30px auto;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <?php require_once __DIR__ . '/../session.php'; require_login(); ?>
    <!-- Session-aware navigation -->
    <nav class="navbar">

        <div class="logo">MobileCare Pro</div>

        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="brands.html">Brands</a></li>
            <li><a href="booking.php">Booking</a></li>
            <li><a href="tracking.php">Tracking</a></li>
            <li><a href="products.php">Shop</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="../backend-php/logout.php">Log out</a></li>
        </ul>

    </nav>

    <!-- UPDATED TRACKING SECTION -->
    <main class="tracking-card">

        <h1>Track Your Repair</h1>

        <p>
            Enter your repair booking ID to check your current
            repair status and booking details.
        </p>

        <form id="trackingForm">

            <label for="trackingId">Tracking ID</label>

            <input
                id="trackingId"
                name="tracking_id"
                type="text"
                placeholder="Enter your tracking ID"
                autocomplete="off"
                required
            >

            <button type="submit" id="trackButton">
                Track Repair
            </button>

        </form>

        <p id="result" role="status" aria-live="polite"></p>

    </main>

    <!-- TRACKING BACKEND CONNECTION -->
    <script>
        const form = document.getElementById('trackingForm');
        const result = document.getElementById('result');
        const trackButton = document.getElementById('trackButton');
        const trackingInput = document.getElementById('trackingId');

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const trackingId = trackingInput.value.trim();

            if (!trackingId) {
                result.textContent = 'Please enter your tracking ID.';
                return;
            }

            result.textContent = 'Checking tracking details...';
            trackButton.disabled = true;
            trackButton.textContent = 'Checking...';

            try {
                const response = await fetch(
                    '../backend-php/tracking-lookup.php?tracking_id='
                    + encodeURIComponent(trackingId),
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        cache: 'no-store'
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    result.textContent =
                        data.message || 'No matching repair booking found.';
                    return;
                }

                // Use textContent to avoid inserting HTML from server data.
                result.textContent =
                    'Tracking ID: ' + (data.tracking_id || trackingId) +
                    '\nCustomer: ' + (data.customer_name || 'Not available') +
                    '\nCurrent Status: ' + (data.status || 'Pending');

            } catch (error) {
                console.error('Tracking error:', error);

                result.textContent =
                    'Unable to retrieve tracking details. ' +
                    'Please check your server connection and try again.';
            } finally {
                trackButton.disabled = false;
                trackButton.textContent = 'Track Repair';
            }
        });
    </script>

    <!-- Existing theme script preserved -->
    <script src="theme.js"></script>

</body>
</html>
