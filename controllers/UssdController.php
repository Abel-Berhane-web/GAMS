<?php
/**
 * GAMS - USSD Controller
 * Handles real USSD gateway requests AND serves the local simulator page.
 * Uses the ussd_sessions table for persistent state management.
 * 
 * ussd_sessions columns:
 *   id, session_id, phone_number, current_state, language, temp_data, created_at, updated_at
 */

class UssdController extends Controller {

    /**
     * Main USSD API endpoint — called by the telecom gateway or our simulator.
     * Expects POST: sessionId, phoneNumber, text
     */
    public function handle(): void {
        header('Content-type: text/plain');

        $sessionId   = $this->input('sessionId', '');
        $phoneNumber = $this->input('phoneNumber', '');
        $text        = $this->input('text', '');

        // Fallback to JSON body
        if (empty($sessionId)) {
            $raw = json_decode(file_get_contents('php://input'), true);
            if ($raw) {
                $sessionId   = $raw['sessionId'] ?? '';
                $phoneNumber = $raw['phoneNumber'] ?? '';
                $text        = $raw['text'] ?? '';
            }
        }

        if (empty($sessionId) || empty($phoneNumber)) {
            echo "END Error: Missing sessionId or phoneNumber.";
            exit;
        }

        // Clean phone number
        $phoneNumber = preg_replace('/[^+0-9]/', '', $phoneNumber);

        // Parse input path
        $inputParts = ($text === '') ? [] : explode('*', $text);
        $level = count($inputParts);

        // Look up user by phone number (try multiple formats)
        $user = $this->findUserByPhone($phoneNumber);
        $firstName = $user ? explode(' ', $user['full_name'])[0] : 'Guest';

        // Load or create session in DB
        $session = $this->getOrCreateSession($sessionId, $phoneNumber);

        // ==========================================
        //  ROUTING
        // ==========================================

        // Level 0: Main Menu
        if ($level === 0) {
            $this->updateSession($sessionId, 'MAIN_MENU', []);
            if ($user) {
                $this->respond("CON 🌾 Welcome to GAMS, $firstName!\n\n1. Check Market Prices\n2. Sell Produce\n3. My Listings\n4. Check Wallet\n5. My Account Info\n0. Exit");
            } else {
                $this->respond("CON 🌾 Welcome to GAMS!\n\n1. Check Market Prices\n2. Register\n0. Exit");
            }
            return;
        }

        $mainChoice = $inputParts[0];

        switch ($mainChoice) {
            case '1': $this->flowCheckPrices($inputParts, $user, $sessionId); break;
            case '2':
                if ($user) {
                    $this->flowSellProduce($inputParts, $user, $sessionId);
                } else {
                    $this->flowRegister($inputParts, $sessionId, $phoneNumber);
                }
                break;
            case '3': $this->flowMyListings($inputParts, $user, $sessionId); break;
            case '4': $this->flowCheckWallet($inputParts, $user, $sessionId); break;
            case '5': $this->flowAccountInfo($inputParts, $user, $sessionId); break;
            case '0': $this->updateSession($sessionId, 'ENDED', []); $this->respond("END Thank you for using GAMS! 🌾"); break;
            default:  $this->respond("END Invalid option. Please try again."); break;
        }
    }

    // ==========================================================
    //  FLOW 1: CHECK MARKET PRICES
    // ==========================================================
    private function flowCheckPrices(array $parts, ?array $user, string $sessionId): void {
        $level = count($parts);

        if ($level === 1) {
            $this->updateSession($sessionId, 'PRICES_CATEGORY', []);
            $categories = $this->db->fetchAll("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY id LIMIT 8");
            if (empty($categories)) {
                $this->respond("END No categories available.");
                return;
            }
            $menu = "CON 📊 Select Category:\n\n";
            foreach ($categories as $i => $cat) {
                $menu .= ($i + 1) . ". " . $cat['name'] . "\n";
            }
            $menu .= "\n0. Back";
            $this->respond($menu);
        }
        else if ($level === 2) {
            if ($parts[1] === '0') {
                $this->updateSession($sessionId, 'MAIN_MENU', []);
                $firstName = $user ? explode(' ', $user['full_name'])[0] : 'Guest';
                $this->respond("CON 🌾 Welcome to GAMS, $firstName!\n\n1. Check Market Prices\n2. Sell Produce\n3. My Listings\n4. Check Wallet\n5. My Account Info\n0. Exit");
                return;
            }

            $catIndex = (int)$parts[1] - 1;
            $categories = $this->db->fetchAll("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY id LIMIT 8");
            if (!isset($categories[$catIndex])) {
                $this->respond("END Invalid category.");
                return;
            }

            $catId = $categories[$catIndex]['id'];
            $catName = $categories[$catIndex]['name'];
            $this->updateSession($sessionId, 'PRICES_VIEW', ['category_id' => $catId]);

            $prices = $this->db->fetchAll(
                "SELECT dp.commodity_name, dp.price, dp.unit, dp.price_date
                 FROM daily_prices dp
                 WHERE dp.category_id = ?
                 ORDER BY dp.price_date DESC, dp.id DESC
                 LIMIT 8",
                [$catId]
            );

            if (empty($prices)) {
                $this->respond("END No prices found for $catName.");
            } else {
                $response = "END 📊 $catName Prices:\n\n";
                foreach ($prices as $p) {
                    $response .= "• " . $p['commodity_name'] . ": " . number_format($p['price'], 0) . " ETB/" . $p['unit'] . "\n";
                }
                $response .= "\nUpdated: " . date('M d', strtotime($prices[0]['price_date']));
                $this->respond($response);
            }
        }
    }

    // ==========================================================
    //  FLOW 2: SELL PRODUCE (Farmers)
    // ==========================================================
    private function flowSellProduce(array $parts, ?array $user, string $sessionId): void {
        if (!$user || $user['role'] !== 'farmer') {
            $this->respond("END This feature is only for registered farmers.");
            return;
        }

        $level = count($parts);

        if ($level === 1) {
            $this->updateSession($sessionId, 'SELL_CROP_NAME', []);
            $this->respond("CON 🌾 Enter crop name:\n(e.g. Teff, Wheat, Barley)");
        }
        else if ($level === 2) {
            $this->updateSession($sessionId, 'SELL_QTY', ['crop' => $parts[1]]);
            $this->respond("CON Crop: " . $parts[1] . "\n\nEnter quantity in Kg:");
        }
        else if ($level === 3) {
            $this->updateSession($sessionId, 'SELL_PRICE', ['crop' => $parts[1], 'qty' => $parts[2]]);
            $this->respond("CON Crop: " . $parts[1] . "\nQty: " . $parts[2] . " Kg\n\nEnter price per Kg (ETB):");
        }
        else if ($level === 4) {
            $crop = $parts[1];
            $qty = $parts[2];
            $price = $parts[3];
            $total = (float)$qty * (float)$price;
            $this->updateSession($sessionId, 'SELL_CONFIRM', ['crop' => $crop, 'qty' => $qty, 'price' => $price]);
            $this->respond("CON 📋 Confirm Listing:\n\nCrop: $crop\nQty: $qty Kg\nPrice: $price ETB/Kg\nTotal: " . number_format($total, 0) . " ETB\n\n1. ✅ Confirm\n2. ❌ Cancel");
        }
        else if ($level === 5) {
            if ($parts[4] === '1') {
                $this->db->insert('products', [
                    'farmer_id'   => $user['id'],
                    'name'        => $parts[1],
                    'quantity'    => (float)$parts[2],
                    'price'       => (float)$parts[3],
                    'unit'        => 'kg',
                    'status'      => 'active',
                ]);
                $this->updateSession($sessionId, 'SELL_DONE', ['result' => 'confirmed']);
                $this->respond("END ✅ Success! Your " . $parts[1] . " has been listed on GAMS marketplace.");
            } else {
                $this->updateSession($sessionId, 'SELL_DONE', ['result' => 'cancelled']);
                $this->respond("END ❌ Listing cancelled.");
            }
        }
    }

    // ==========================================================
    //  FLOW 3: MY LISTINGS
    // ==========================================================
    private function flowMyListings(array $parts, ?array $user, string $sessionId): void {
        if (!$user || $user['role'] !== 'farmer') {
            $this->respond("END This feature is for registered farmers only.");
            return;
        }

        $this->updateSession($sessionId, 'MY_LISTINGS', []);
        $products = $this->db->fetchAll(
            "SELECT name, quantity, price, unit, status FROM products WHERE farmer_id = ? ORDER BY id DESC LIMIT 5",
            [$user['id']]
        );

        if (empty($products)) {
            $this->respond("END You have no listings.\n\nDial again → option 2 to sell.");
        } else {
            $response = "END 📦 Your Listings:\n\n";
            foreach ($products as $p) {
                $status = $p['status'] === 'active' ? '🟢' : '🔴';
                $response .= "$status " . $p['name'] . " - " . $p['quantity'] . $p['unit'] . " @ " . number_format($p['price'], 0) . " ETB\n";
            }
            $this->respond($response);
        }
    }

    // ==========================================================
    //  FLOW 4: CHECK WALLET
    // ==========================================================
    private function flowCheckWallet(array $parts, ?array $user, string $sessionId): void {
        if (!$user) {
            $this->respond("END Please register on GAMS first.");
            return;
        }

        $this->updateSession($sessionId, 'WALLET', []);
        $wallet = $this->db->fetch("SELECT balance FROM wallets WHERE user_id = ?", [$user['id']]);
        $balance = $wallet ? number_format($wallet['balance'], 2) : '0.00';
        $this->respond("END 💰 Wallet Balance:\n\n$balance ETB\n\nVisit gams.infinityfree.io to deposit or withdraw.");
    }

    // ==========================================================
    //  FLOW 5: ACCOUNT INFO
    // ==========================================================
    private function flowAccountInfo(array $parts, ?array $user, string $sessionId): void {
        if (!$user) {
            $this->respond("END No account found for this phone number.");
            return;
        }

        $this->updateSession($sessionId, 'ACCOUNT_INFO', []);

        $wallet = $this->db->fetch("SELECT balance FROM wallets WHERE user_id = ?", [$user['id']]);
        $balance = $wallet ? number_format($wallet['balance'], 2) : '0.00';

        $productCount = $this->db->count('products', 'farmer_id = ?', [$user['id']]);

        $response  = "END 👤 Account Info:\n\n";
        $response .= "Name: " . $user['full_name'] . "\n";
        $response .= "Phone: " . $user['phone'] . "\n";
        $response .= "Role: " . ucfirst(str_replace('_', ' ', $user['role'])) . "\n";
        $response .= "Status: " . ucfirst($user['status']) . "\n";
        $response .= "Wallet: $balance ETB\n";
        if ($user['role'] === 'farmer') {
            $response .= "Listings: $productCount products\n";
        }
        $this->respond($response);
    }

    // ==========================================================
    //  FLOW: REGISTRATION (for unregistered users)
    // ==========================================================
    private function flowRegister(array $parts, string $sessionId, string $phoneNumber): void {
        $level = count($parts);

        if ($level === 1) {
            $this->updateSession($sessionId, 'REG_NAME', []);
            $this->respond("CON 📝 Registration\n\nEnter your full name:");
        }
        else if ($level === 2) {
            $this->updateSession($sessionId, 'REG_ROLE', ['name' => $parts[1]]);
            $this->respond("CON Name: " . $parts[1] . "\n\nSelect your role:\n1. Farmer\n2. Buyer");
        }
        else if ($level === 3) {
            $name = $parts[1];
            $roleChoice = $parts[2];
            $role = ($roleChoice === '1') ? 'farmer' : 'buyer';
            $this->updateSession($sessionId, 'REG_CONFIRM', ['name' => $name, 'role' => $role]);
            $this->respond("CON 📋 Confirm Registration:\n\nName: $name\nPhone: $phoneNumber\nRole: " . ucfirst($role) . "\n\n1. ✅ Confirm\n2. ❌ Cancel");
        }
        else if ($level === 4) {
            if ($parts[3] === '1') {
                $name = $parts[1];
                $role = ($parts[2] === '1') ? 'farmer' : 'buyer';

                // Create the user
                $userId = $this->db->insert('users', [
                    'full_name' => $name,
                    'phone'     => $phoneNumber,
                    'role'      => $role,
                    'status'    => 'active',
                    'password'  => password_hash('ussd_' . $phoneNumber, PASSWORD_DEFAULT),
                ]);

                // Create wallet
                $this->db->insert('wallets', [
                    'user_id' => $userId,
                    'balance' => 0,
                ]);

                // If farmer, create farmer_details
                if ($role === 'farmer') {
                    $this->db->insert('farmer_details', [
                        'user_id' => $userId,
                        'verification_status' => 'pending',
                    ]);
                }

                $this->updateSession($sessionId, 'REG_DONE', ['user_id' => $userId]);
                $this->respond("END ✅ Welcome to GAMS, $name!\n\nYour account has been created.\nDial again to start using the marketplace.");
            } else {
                $this->updateSession($sessionId, 'REG_CANCELLED', []);
                $this->respond("END ❌ Registration cancelled.");
            }
        }
    }

    // ==========================================================
    //  SESSION MANAGEMENT (ussd_sessions table)
    // ==========================================================
    private function getOrCreateSession(string $sessionId, string $phone): array {
        $session = $this->db->fetch("SELECT * FROM ussd_sessions WHERE session_id = ?", [$sessionId]);
        if ($session) {
            return $session;
        }

        $this->db->insert('ussd_sessions', [
            'session_id'    => $sessionId,
            'phone_number'  => $phone,
            'current_state' => 'INIT',
            'language'      => 'en',
            'temp_data'     => json_encode([]),
        ]);

        return $this->db->fetch("SELECT * FROM ussd_sessions WHERE session_id = ?", [$sessionId]);
    }

    private function updateSession(string $sessionId, string $state, array $data): void {
        $this->db->update('ussd_sessions', [
            'current_state' => $state,
            'temp_data'     => json_encode($data),
            'updated_at'    => date('Y-m-d H:i:s'),
        ], 'session_id = ?', [$sessionId]);
    }

    // ==========================================================
    //  FIND USER BY PHONE (tries multiple formats)
    // ==========================================================
    private function findUserByPhone(string $phone): ?array {
        // Try exact match
        $user = $this->db->fetch("SELECT * FROM users WHERE phone = ?", [$phone]);
        if ($user) return $user;

        // Try without + prefix
        $user = $this->db->fetch("SELECT * FROM users WHERE phone = ?", [ltrim($phone, '+')]);
        if ($user) return $user;

        // Try local format: +251911... -> 0911...
        if (strlen($phone) > 10) {
            $local = '0' . substr($phone, -9);
            $user = $this->db->fetch("SELECT * FROM users WHERE phone = ?", [$local]);
            if ($user) return $user;
        }

        // Try with country code: 0911... -> +251911...
        if (str_starts_with($phone, '0') && strlen($phone) === 10) {
            $intl = '+251' . substr($phone, 1);
            $user = $this->db->fetch("SELECT * FROM users WHERE phone = ?", [$intl]);
            if ($user) return $user;
        }

        return null;
    }

    // ==========================================================
    //  HELPERS
    // ==========================================================
    private function respond(string $text): void {
        echo $text;
        exit;
    }

    /**
     * API: Look up a user by phone number (for the simulator)
     */
    public function lookupUser(): void {
        header('Content-Type: application/json');
        $phone = $this->input('phone', '');
        if (empty($phone)) {
            echo json_encode(['found' => false, 'message' => 'No phone number provided']);
            exit;
        }

        $user = $this->findUserByPhone($phone);
        if ($user) {
            $wallet = $this->db->fetch("SELECT balance FROM wallets WHERE user_id = ?", [$user['id']]);
            $productCount = $this->db->count('products', 'farmer_id = ?', [$user['id']]);

            echo json_encode([
                'found' => true,
                'user' => [
                    'id'        => $user['id'],
                    'full_name' => $user['full_name'],
                    'phone'     => $user['phone'],
                    'role'      => ucfirst(str_replace('_', ' ', $user['role'])),
                    'status'    => ucfirst($user['status']),
                    'balance'   => $wallet ? number_format($wallet['balance'], 2) : '0.00',
                    'products'  => $productCount,
                    'joined'    => date('M d, Y', strtotime($user['created_at'])),
                ],
            ]);
        } else {
            echo json_encode(['found' => false, 'message' => 'No user found with this number']);
        }
        exit;
    }

    /**
     * API: Get recent USSD sessions (for the simulator log)
     */
    public function recentSessions(): void {
        header('Content-Type: application/json');
        $phone = $this->input('phone', '');
        $sessions = $this->db->fetchAll(
            "SELECT session_id, phone_number, current_state, language, temp_data, created_at, updated_at 
             FROM ussd_sessions 
             WHERE phone_number = ? 
             ORDER BY id DESC LIMIT 10",
            [$phone]
        );
        echo json_encode(['sessions' => $sessions]);
        exit;
    }

    // ==========================================================
    //  SIMULATOR PAGE (public-facing)
    // ==========================================================
    public function simulator(): void {
        $this->view('ussd.simulator', [
            'title' => 'USSD Simulator'
        ]);
    }
}
