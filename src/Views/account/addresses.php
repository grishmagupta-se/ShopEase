<div class="container">
    <h1>My Addresses</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="addresses-container">
        <div class="address-list">
            <?php if (empty($addresses)): ?>
                <div class="no-addresses">
                    <p>You don't have any saved addresses yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($addresses as $address): ?>
                    <div class="address-card <?php echo $address['is_default'] ? 'default' : ''; ?>">
                        <?php if ($address['is_default']): ?>
                            <div class="default-badge">Default</div>
                        <?php endif; ?>
                        
                        <div class="address-details">
                            <p><?php echo htmlspecialchars($address['address_line1']); ?></p>
                            <?php if (!empty($address['address_line2'])): ?>
                                <p><?php echo htmlspecialchars($address['address_line2']); ?></p>
                            <?php endif; ?>
                            <p>
                                <?php echo htmlspecialchars($address['city']); ?>, 
                                <?php echo htmlspecialchars($address['state']); ?> 
                                <?php echo htmlspecialchars($address['postcode']); ?>
                            </p>
                            <p><?php echo htmlspecialchars($address['country']); ?></p>
                            <p>Phone: <?php echo htmlspecialchars($address['phone']); ?></p>
                        </div>
                        
                        <div class="address-actions">
                            <a href="/account/address/delete/<?php echo $address['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this address?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="address-form-container">
            <h2 id="form-title">Add New Address</h2>
            <form id="address-form" action="/account/address/add" method="post">
                <input type="hidden" id="address_id" name="address_id" value="">
                
                <div class="form-group">
                    <label for="address_line1">Address Line 1</label>
                    <input type="text" id="address_line1" name="address_line1" required>
                    <?php if (isset($_SESSION['errors']['address_line1'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['address_line1'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="address_line2">Address Line 2 (Optional)</label>
                    <input type="text" id="address_line2" name="address_line2">
                </div>
                
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required>
                    <?php if (isset($_SESSION['errors']['city'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['city'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="state">State/Province</label>
                    <input type="text" id="state" name="state" required>
                    <?php if (isset($_SESSION['errors']['state'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['state'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" required>
                    <?php if (isset($_SESSION['errors']['country'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['country'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="postcode">Postal/Zip Code</label>
                    <input type="text" id="postcode" name="postcode" required>
                    <?php if (isset($_SESSION['errors']['postcode'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['postcode'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                    <?php if (isset($_SESSION['errors']['phone'])): ?>
                        <div class="error"><?php echo $_SESSION['errors']['phone'][0]; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group checkbox">
                    <input type="checkbox" id="is_default" name="is_default">
                    <label for="is_default">Set as default address</label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Address</button>
                    <button type="button" class="btn" id="cancel-edit" style="display: none;" onclick="cancelEdit()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Myntra-Inspired Address UI Theme */

.addresses-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 25px;
    font-family: 'Montserrat', sans-serif;
}

.address-list, .address-form-container {
    flex: 1;
    min-width: 300px;
}

.address-card {
    background-color: #fff0f2; /* Soft pink shade matching Myntra's UI */
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 25px;
    box-shadow: 0 4px 14px rgba(248,87,166,0.3);
    position: relative;
    color: #29303e;
    transition: box-shadow 0.3s ease;
}

.address-card:hover {
    box-shadow: 0 6px 20px rgba(248,87,166,0.5);
}

.address-card.default {
    border: 2px solid #f857a6; /* Myntra pink border for default */
}

.default-badge {
    position: absolute;
    top: 14px;
    right: 14px;
    background: #f857a6;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(248,87,166,0.6);
}

.address-details p {
    margin: 6px 0;
    font-size: 15px;
    font-weight: 500;
    color: #6c6c7a;
}

.address-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.btn-edit, .btn-delete {
    padding: 10px 22px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 0.9rem;
    text-align: center;
    transition: background 0.3s ease;
    border: none;
    font-weight: 700;
    letter-spacing: 0.05em;
}

.btn-edit {
    background: linear-gradient(90deg, #f857a6 0%, #ff5858 100%); /* Myntra pink gradient */
    color: white;
    box-shadow: 0 6px 15px rgba(248,87,166,0.5);
}

.btn-edit:hover {
    background: linear-gradient(90deg, #ff5858 0%, #f857a6 100%);
}

.btn-delete {
    background: #ff3b5c; /* Deep red for delete action */
    color: white;
    box-shadow: 0 4px 12px rgba(255,59,92,0.5);
}

.btn-delete:hover {
    background: #e32b4a;
}

.no-addresses {
    background-color: #fff0f2;
    border-radius: 14px;
    padding: 24px;
    text-align: center;
    color: #353742;
    font-weight: 600;
    box-shadow: 0 4px 14px rgba(248,87,166,0.3);
}

.address-form-container {
    background-color: #fff0f2;
    border-radius: 14px;
    padding: 30px 25px;
    box-shadow: 0 4px 14px rgba(248,87,166,0.3);
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 700;
    color: #f857a6;
}

.form-group input[type="text"],
.form-group input[type="tel"] {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ffd4db;
    border-radius: 12px;
    font-size: 15px;
    color: #4c4c5e;
    transition: border-color 0.3s ease;
}

.form-group input[type="text"]:focus,
.form-group input[type="tel"]:focus {
    border-color: #f857a6;
    outline: none;
}

.form-group.checkbox {
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-group.checkbox input {
    margin: 0;
}

.form-group.checkbox label {
    margin-bottom: 0;
    font-weight: 600;
    color: #6c6c7a;
}

.form-actions {
    display: flex;
    gap: 15px;
}

.error {
    color: #ff3b5c;
    font-size: 0.9em;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .addresses-container {
        flex-direction: column;
    }
}
</style>

<script>
    // Clear form errors when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (isset($_SESSION['errors'])): ?>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['old'])): ?>
            <?php unset($_SESSION['old']); ?>
        <?php endif; ?>
    });
    
    function editAddress(addressId) {
        // Find the address data from the page
        const addressCard = document.querySelector(`.address-card:has(button[onclick="editAddress(${addressId})"])`);
        
        if (!addressCard) return;
        
        // Extract address details
        const addressLines = addressCard.querySelectorAll('.address-details p');
        const addressLine1 = addressLines[0].textContent.trim();
        let addressLine2 = '';
        let cityStateZip = '';
        let country = '';
        let phone = '';
        
        if (addressLines.length > 3) {
            // Has address line 2
            addressLine2 = addressLines[1].textContent.trim();
            cityStateZip = addressLines[2].textContent.trim();
            country = addressLines[3].textContent.trim();
            phone = addressLines[4].textContent.replace('Phone:', '').trim();
        } else {
            // No address line 2
            cityStateZip = addressLines[1].textContent.trim();
            country = addressLines[2].textContent.trim();
            phone = addressLines[3].textContent.replace('Phone:', '').trim();
        }
        
        // Extract city, state, zip
        const cityStateZipMatch = cityStateZip.match(/(.*?),\s*(.*?)\s*(.*?)$/);
        const city = cityStateZipMatch ? cityStateZipMatch[1].trim() : '';
        const state = cityStateZipMatch ? cityStateZipMatch[2].trim() : '';
        const postcode = cityStateZipMatch ? cityStateZipMatch[3].trim() : '';
        
        // Check if it's the default address
        const isDefault = addressCard.classList.contains('default');
        
        // Update form
        document.getElementById('form-title').textContent = 'Edit Address';
        document.getElementById('address-form').action = `/account/address/update/${addressId}`;
        document.getElementById('address_id').value = addressId;
        document.getElementById('address_line1').value = addressLine1;
        document.getElementById('address_line2').value = addressLine2;
        document.getElementById('city').value = city;
        document.getElementById('state').value = state;
        document.getElementById('country').value = country;
        document.getElementById('postcode').value = postcode;
        document.getElementById('phone').value = phone;
        document.getElementById('is_default').checked = isDefault;
        
        // Show cancel button
        document.getElementById('cancel-edit').style.display = 'block';
        
        // Scroll to form
        document.querySelector('.address-form-container').scrollIntoView({ behavior: 'smooth' });
    }
    
    function cancelEdit() {
        // Reset form
        document.getElementById('form-title').textContent = 'Add New Address';
        document.getElementById('address-form').action = '/account/address/add';
        document.getElementById('address-form').reset();
        document.getElementById('address_id').value = '';
        
        // Hide cancel button
        document.getElementById('cancel-edit').style.display = 'none';
    }
</script>

