<?php
/**
 * SMF2Donations
 * A comprehensive donation management system for SMF 2.1.6+
 * 
 * @package SMF2Donations
 * @version 1.0.0
 * @author SMF2Donations Team
 * @copyright 2025
 * @license BSD 3-Clause
 *
 * Template file for donation form display
 */

// Prevent direct access
if (!defined('SMF'))
    die('Hacking attempt...');

/**
 * Main donation form template
 */
function template_donation_form()
{
    global $context, $scripturl, $txt;
    
    // Load the CSS file
    echo '
    <link rel="stylesheet" type="text/css" href="', $context['theme_url'], '/css/SMF2Donations.css" />';
    
    echo '
    <div class="donation-form">
        <h2 class="form-title">', $txt['smf2donations_support_community'], '</h2>
        
        <form action="https://www.paypal.com/cgi-bin/webscr" method="post" id="donationForm">
            <!-- PayPal Hidden Fields -->
            <input type="hidden" name="cmd" value="_donations">
            <input type="hidden" name="business" value="', $context['donation_paypal_email'], '">
            <input type="hidden" name="custom" value="', $context['user']['id'], '">
            <input type="hidden" name="on0" value="1">
            <input type="hidden" name="item_name" value="', $txt['smf2donations_item_name'], '">
            <input type="hidden" name="item_number" value="222">
            <input type="hidden" name="no_shipping" value="1">
            <input type="hidden" name="image_url" value="', $context['donation_logo_url'], '">
            <input type="hidden" name="notify_url" value="', $scripturl, '?action=donations;sa=ipn">
            <input type="hidden" name="cancel_return" value="', $scripturl, '?action=donations">
            <input type="hidden" name="return" value="', $scripturl, '?action=profile;area=showdonations;u=', $context['user']['id'], '">
            <input type="hidden" name="lc" value="US">
            <input type="hidden" name="amount" id="finalAmount">
            <input type="hidden" name="currency_code" id="finalCurrency" value="USD">
            
            <!-- Amount Selection -->
            <div class="form-group">
                <label for="amountOptions">', $txt['smf2donations_choose_amount'], ':</label>
                <select id="amountOptions">
                    <option value="1.00">$1.00</option>
                    <option value="5.00" selected>$5.00 (', $txt['smf2donations_recommended'], ')</option>
                    <option value="10.00">$10.00</option>
                    <option value="20.00">$20.00</option>
                    <option value="50.00">$50.00</option>
                    <option value="100.00">$100.00</option>
                    <option value="custom">', $txt['smf2donations_custom_amount'], '</option>
                </select>
                
                <!-- Custom Amount Input -->
                <input type="text" id="custom_amount" placeholder="', $txt['smf2donations_enter_amount'], '" style="display:none; margin-top: 10px;">
                <div class="error-message" id="amountError">', $txt['smf2donations_amount_error'], '</div>
                
                <div class="amount-display" id="amountDisplay">Selected: $5.00 USD</div>
            </div>
            
            <!-- Currency Selection -->
            <div class="form-group">
                <label>', $txt['smf2donations_select_currency'], ':</label>
                <div class="currency-grid">';
    
    // Currency options
    $currencies = array(
        'AUD' => '$ AUD',
        'CAD' => '$ CAD', 
        'EUR' => '€ EUR',
        'GBP' => '£ GBP',
        'ILS' => '₪ ILS',
        'JPY' => '¥ JPY',
        'MXN' => '$ MXN',
        'USD' => '$ USD'
    );
    
    foreach ($currencies as $code => $display) {
        $selected = $code == 'USD' ? ' selected' : '';
        $checked = $code == 'USD' ? ' checked' : '';
        
        echo '
                    <div class="currency-option', $selected, '" data-currency="', $code, '">
                        <input type="radio" name="currency_selection" value="', $code, '" id="cur_', $code, '"', $checked, '>
                        <label for="cur_', $code, '">', $display, '</label>
                    </div>';
    }
    
    echo '
                </div>
            </div>
            
            <!-- Privacy Option -->
            <div class="form-group">
                <label for="privacy_option">', $txt['smf2donations_privacy_setting'], ':</label>
                <select name="os0" id="privacy_option" class="privacy-select">
                    <option value="Yes" selected>', $txt['smf2donations_show_username'], '</option>
                    <option value="No">', $txt['smf2donations_anonymous'], '</option>
                </select>
            </div>
            
            <!-- Recurring Donation Option -->
            <div class="form-group">
                <div class="recurring-option" id="recurringOption">
                    <input type="checkbox" id="recurring_donation" name="recurring_donation">
                    <label for="recurring_donation">', $txt['smf2donations_recurring'], '</label>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="form-group">
                <button type="submit" class="submit-button">
                    <img src="https://www.paypalobjects.com/en_US/i/btn/btn_donate_LG.gif" alt="', $txt['smf2donations_donate_paypal'], '">
                </button>
            </div>
        </form>
    </div>';
    
    // Add JavaScript
    echo '
    <script>
        // Currency symbols mapping
        const currencySymbols = {
            "USD": "$", "CAD": "$", "AUD": "$", "MXN": "$",
            "EUR": "€", "GBP": "£", "ILS": "₪", "JPY": "¥"
        };
        
        // Initialize form
        let currentCurrency = "USD";
        let currentAmount = 5.00;
        
        // Amount selection handling
        document.getElementById("amountOptions").addEventListener("change", function() {
            const customAmountInput = document.getElementById("custom_amount");
            const amountError = document.getElementById("amountError");
            
            if (this.value === "custom") {
                customAmountInput.style.display = "block";
                customAmountInput.focus();
            } else {
                customAmountInput.style.display = "none";
                currentAmount = parseFloat(this.value);
                amountError.style.display = "none";
            }
            updateAmountDisplay();
        });
        
        // Custom amount input handling
        document.getElementById("custom_amount").addEventListener("input", function() {
            const value = parseFloat(this.value);
            if (!isNaN(value) && value > 0) {
                currentAmount = value;
                document.getElementById("amountError").style.display = "none";
            }
            updateAmountDisplay();
        });
        
        // Currency selection handling
        document.querySelectorAll("input[name=\'currency_selection\']").forEach(radio => {
            radio.addEventListener("change", function() {
                // Update visual selection
                document.querySelectorAll(".currency-option").forEach(option => {
                    option.classList.remove("selected");
                });
                this.parentElement.classList.add("selected");
                
                currentCurrency = this.value;
                updateAmountDisplay();
            });
        });
        
        // Update amount display
        function updateAmountDisplay() {
            const symbol = currencySymbols[currentCurrency];
            const amountDisplay = document.getElementById("amountDisplay");
            amountDisplay.textContent = `Selected: ${symbol}${currentAmount.toFixed(2)} ${currentCurrency}`;
        }
        
        // Form submission handling
        document.getElementById("donationForm").addEventListener("submit", function(event) {
            const isRecurring = document.getElementById("recurring_donation").checked;
            const amountSelect = document.getElementById("amountOptions");
            const customAmountInput = document.getElementById("custom_amount");
            const amountError = document.getElementById("amountError");
            
            // Validate amount
            let finalAmount;
            if (amountSelect.value === "custom") {
                finalAmount = parseFloat(customAmountInput.value);
                if (isNaN(finalAmount) || finalAmount < 0.50) {
                    amountError.style.display = "block";
                    event.preventDefault();
                    return;
                }
            } else {
                finalAmount = parseFloat(amountSelect.value);
            }
            
            // Set hidden field values
            document.getElementById("finalAmount").value = finalAmount.toFixed(2);
            document.getElementById("finalCurrency").value = currentCurrency;
            
            // Handle recurring donation
            if (isRecurring) {
                this.elements["cmd"].value = "_xclick-subscriptions";
                this.appendChild(createHiddenInput("a3", finalAmount.toFixed(2)));
                this.appendChild(createHiddenInput("p3", "1"));
                this.appendChild(createHiddenInput("t3", "M"));
                this.appendChild(createHiddenInput("src", "1"));
                this.appendChild(createHiddenInput("sra", "1"));
                this.appendChild(createHiddenInput("no_note", "1"));
            }
        });
        
        // Helper function to create hidden inputs
        function createHiddenInput(name, value) {
            const input = document.createElement("input");
            input.setAttribute("type", "hidden");
            input.setAttribute("name", name);
            input.setAttribute("value", value);
            return input;
        }
        
        // Initialize display
        updateAmountDisplay();
    </script>';
}

/**
 * Template for donation history/management
 */
function template_donation_history()
{
    global $context, $txt;
    
    echo '
    <div class="donation-history">
        <h3>', $txt['smf2donations_history'], '</h3>
        <!-- Add donation history content here -->
    </div>';
}
?>