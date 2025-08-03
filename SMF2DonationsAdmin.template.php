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
 * SMF2Donations - Admin Template
 */

function template_smf2donations_dashboard()
{
    global $context, $txt, $scripturl;
    
    echo '
    <div class="cat_bar">
        <h3 class="catbg">
            <img src="', $GLOBALS['settings']['images_url'], '/admin/donation.png" alt="" class="icon" />
            ', $txt['smf2donations_admin_dashboard'], '
        </h3>
    </div>';
    
    // Statistics Cards
    echo '
    <div class="windowbg">
        <div class="content">
            <div class="donation-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <h3>', number_format($context['stats']['total_amount'] ?? 0, 2), ' ', $context['goal_progress']['currency'], '</h3>
                        <p>', $txt['smf2donations_total_raised'], '</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-content">
                        <h3>', $context['stats']['total_donations'] ?? 0, '</h3>
                        <p>', $txt['smf2donations_total_donations'], '</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-content">
                        <h3>', number_format($context['stats']['month_amount'] ?? 0, 2), ' ', $context['goal_progress']['currency'], '</h3>
                        <p>', $txt['smf2donations_this_month'], '</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3>', round($context['goal_progress']['percentage'] ?? 0, 1), '%</h3>
                        <p>Goal Progress</p>
                    </div>
                </div>
            </div>
        </div>
    </div>';
    
    // Current Goal Progress
    echo '
    <div class="cat_bar">
        <h3 class="catbg">', $txt['smf2donations_current_goal'], ' - ', $context['goal_progress']['month'], '</h3>
    </div>
    <div class="windowbg">
        <div class="content">
            <div class="goal-progress-admin">
                <div class="progress-bar-admin">
                    <div class="progress-fill-admin" style="width: ', $context['goal_progress']['percentage'], '%"></div>
                    <div class="progress-text-admin">
                        ', number_format($context['goal_progress']['raised'], 2), ' / ', number_format($context['goal_progress']['goal'], 2), ' ', $context['goal_progress']['currency'], '
                    </div>
                </div>
                <p class="progress-percentage">', round($context['goal_progress']['percentage'], 1), '% Complete</p>
            </div>
        </div>
    </div>';
    
    // Recent Donations
    if (!empty($context['recent_donations'])) {
        echo '
        <div class="cat_bar">
            <h3 class="catbg">', $txt['smf2donations_recent_activity'], '</h3>
        </div>
        <div class="windowbg">
            <div class="content">
                <table class="table_grid">
                    <thead>
                        <tr class="catbg">
                            <th>', $txt['smf2donations_member'], '</th>
                            <th>', $txt['smf2donations_amount'], '</th>
                            <th>', $txt['smf2donations_currency'], '</th>
                            <th>', $txt['smf2donations_date'], '</th>
                            <th>', $txt['smf2donations_status'], '</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach (array_slice($context['recent_donations'], 0, 10) as $donation) {
            $member_name = !empty($donation['real_name']) ? $donation['real_name'] : ($donation['is_anonymous'] ? $txt['smf2donations_anonymous_donor'] : 'Guest');
            echo '
                        <tr class="windowbg2">
                            <td>', $member_name, '</td>
                            <td>', number_format($donation['amount'], 2), '</td>
                            <td>', $donation['currency_code'], '</td>
                            <td>', timeformat($donation['date_donated']), '</td>
                            <td><span class="success">✓ ', $donation['payment_status'], '</span></td>
                        </tr>';
        }
        
        echo '
                    </tbody>
                </table>
                <p><a href="', $scripturl, '?action=admin;area=smf2donations_history">', $txt['smf2donations_view_all'], '</a></p>
            </div>
        </div>';
    }
}
function template_smf2donations_settings()
{
    global $context, $txt, $scripturl, $modSettings;
    
    echo '
    <div class="cat_bar">
        <h3 class="catbg">
            <img src="', $GLOBALS['settings']['images_url'], '/admin/features.png" alt="" class="icon" />
            ', $txt['smf2donations_admin_settings'], '
        </h3>
    </div>';
    
    if (!empty($context['saved'])) {
        echo '
        <div class="infobox">', $txt['smf2donations_settings_saved'], '</div>';
    }
    
    echo '
    <form action="', $scripturl, '?action=admin;area=smf2donations_settings" method="post" accept-charset="', $context['character_set'], '">
        <div class="windowbg">
            <div class="content">
                <dl class="settings">
                    <dt>
                        <label for="smf2donations_enable">', $txt['smf2donations_enable'], '</label>
                        <div class="smalltext">', $txt['smf2donations_enable_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="checkbox" name="smf2donations_enable" id="smf2donations_enable" value="1"', !empty($modSettings['smf2donations_enable']) ? ' checked' : '', ' />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_paypal_email">', $txt['smf2donations_paypal_email'], '</label>
                        <div class="smalltext">', $txt['smf2donations_paypal_email_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="email" name="smf2donations_paypal_email" id="smf2donations_paypal_email" value="', $modSettings['smf2donations_paypal_email'] ?? '', '" size="50" />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_currencies">', $txt['smf2donations_currencies'], '</label>
                        <div class="smalltext">', $txt['smf2donations_currencies_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="text" name="smf2donations_currencies" id="smf2donations_currencies" value="', $modSettings['smf2donations_currencies'] ?? 'USD,EUR,GBP,CAD', '" size="50" />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_amounts">', $txt['smf2donations_amounts'], '</label>
                        <div class="smalltext">', $txt['smf2donations_amounts_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="text" name="smf2donations_amounts" id="smf2donations_amounts" value="', $modSettings['smf2donations_amounts'] ?? '5,10,20,50,100', '" size="30" />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_default_amount">', $txt['smf2donations_default_amount'], '</label>
                    </dt>
                    <dd>
                        <input type="number" name="smf2donations_default_amount" id="smf2donations_default_amount" value="', $modSettings['smf2donations_default_amount'] ?? '10', '" min="1" step="0.01" />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_default_currency">', $txt['smf2donations_default_currency'], '</label>
                    </dt>
                    <dd>
                        <select name="smf2donations_default_currency" id="smf2donations_default_currency">
                            <option value="USD"', ($modSettings['smf2donations_default_currency'] ?? 'USD') == 'USD' ? ' selected' : '', '>USD</option>
                            <option value="EUR"', ($modSettings['smf2donations_default_currency'] ?? '') == 'EUR' ? ' selected' : '', '>EUR</option>
                            <option value="GBP"', ($modSettings['smf2donations_default_currency'] ?? '') == 'GBP' ? ' selected' : '', '>GBP</option>
                            <option value="CAD"', ($modSettings['smf2donations_default_currency'] ?? '') == 'CAD' ? ' selected' : '', '>CAD</option>
                            <option value="AUD"', ($modSettings['smf2donations_default_currency'] ?? '') == 'AUD' ? ' selected' : '', '>AUD</option>
                        </select>
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_monthly_goal">', $txt['smf2donations_monthly_goal'], '</label>
                        <div class="smalltext">', $txt['smf2donations_monthly_goal_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="number" name="smf2donations_monthly_goal" id="smf2donations_monthly_goal" value="', $modSettings['smf2donations_monthly_goal'] ?? '500', '" min="0" step="0.01" />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_base_currency">', $txt['smf2donations_base_currency'], '</label>
                        <div class="smalltext">', $txt['smf2donations_base_currency_desc'], '</div>
                    </dt>
                    <dd>
                        <select name="smf2donations_base_currency" id="smf2donations_base_currency">
                            <option value="USD"', ($modSettings['smf2donations_base_currency'] ?? 'USD') == 'USD' ? ' selected' : '', '>USD</option>
                            <option value="EUR"', ($modSettings['smf2donations_base_currency'] ?? '') == 'EUR' ? ' selected' : '', '>EUR</option>
                            <option value="GBP"', ($modSettings['smf2donations_base_currency'] ?? '') == 'GBP' ? ' selected' : '', '>GBP</option>
                            <option value="CAD"', ($modSettings['smf2donations_base_currency'] ?? '') == 'CAD' ? ' selected' : '', '>CAD</option>
                        </select>
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_donor_group">', $txt['smf2donations_donor_group'], '</label>
                        <div class="smalltext">', $txt['smf2donations_donor_group_desc'], '</div>
                    </dt>
                    <dd>
                        <select name="smf2donations_donor_group" id="smf2donations_donor_group">
                            <option value="0">-- None --</option>';
    
    // Get member groups
    $request = $GLOBALS['smcFunc']['db_query']('', '
        SELECT id_group, group_name FROM {db_prefix}membergroups
        WHERE id_group > 0 AND min_posts = -1
        ORDER BY group_name'
    );
    
    while ($row = $GLOBALS['smcFunc']['db_fetch_assoc']($request)) {
        $selected = ($modSettings['smf2donations_donor_group'] ?? 0) == $row['id_group'] ? ' selected' : '';
        echo '
                            <option value="', $row['id_group'], '"', $selected, '>', $row['group_name'], '</option>';
    }
    $GLOBALS['smcFunc']['db_free_result']($request);
    
    echo '
                        </select>
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_thank_you_pm">', $txt['smf2donations_thank_you_pm'], '</label>
                        <div class="smalltext">', $txt['smf2donations_thank_you_pm_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="checkbox" name="smf2donations_thank_you_pm" id="smf2donations_thank_you_pm" value="1"', !empty($modSettings['smf2donations_thank_you_pm']) ? ' checked' : '', ' />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_show_ticker">', $txt['smf2donations_show_ticker'], '</label>
                        <div class="smalltext">', $txt['smf2donations_show_ticker_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="checkbox" name="smf2donations_show_ticker" id="smf2donations_show_ticker" value="1"', !empty($modSettings['smf2donations_show_ticker']) ? ' checked' : '', ' />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_show_progress">', $txt['smf2donations_show_progress'], '</label>
                        <div class="smalltext">', $txt['smf2donations_show_progress_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="checkbox" name="smf2donations_show_progress" id="smf2donations_show_progress" value="1"', !empty($modSettings['smf2donations_show_progress']) ? ' checked' : '', ' />
                    </dd>
                    
                    <dt>
                        <label for="smf2donations_logo_url">', $txt['smf2donations_logo_url'], '</label>
                        <div class="smalltext">', $txt['smf2donations_logo_url_desc'], '</div>
                    </dt>
                    <dd>
                        <input type="url" name="smf2donations_logo_url" id="smf2donations_logo_url" value="', $modSettings['smf2donations_logo_url'] ?? '', '" size="60" />
                    </dd>
                </dl>
                
                <hr class="hrcolor" />
                
                <div class="righttext">
                    <input type="submit" name="save_settings" value="', $txt['smf2donations_save_settings'], '" class="button_submit" />
                    <input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '" />
                </div>
            </div>
        </div>
    </form>';
}
function template_smf2donations_goals()
{
    global $context, $txt, $scripturl;
    
    echo '
    <div class="cat_bar">
        <h3 class="catbg">
            <img src="', $GLOBALS['settings']['images_url'], '/admin/calendar.png" alt="" class="icon" />
            ', $txt['smf2donations_admin_goals'], '
        </h3>
    </div>';
    
    if (!empty($context['updated'])) {
        echo '
        <div class="infobox">', $txt['smf2donations_goal_updated'], '</div>';
    }
    
    // Set Goal Form
    echo '
    <div class="windowbg">
        <div class="content">
            <h4>', $txt['smf2donations_set_goal'], '</h4>
            <form action="', $scripturl, '?action=admin;area=smf2donations_goals" method="post">
                <dl class="settings">
                    <dt>
                        <label for="goal_month">', $txt['smf2donations_goal_month'], '</label>
                    </dt>
                    <dd>
                        <input type="month" name="goal_month" id="goal_month" value="', date('Y-m'), '" />
                    </dd>
                    
                    <dt>
                        <label for="goal_amount">', $txt['smf2donations_goal_amount'], '</label>
                    </dt>
                    <dd>
                        <input type="number" name="goal_amount" id="goal_amount" min="0" step="0.01" value="500" />
                    </dd>
                    
                    <dt>
                        <label for="goal_currency">', $txt['smf2donations_goal_currency'], '</label>
                    </dt>
                    <dd>
                        <select name="goal_currency" id="goal_currency">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="GBP">GBP</option>
                            <option value="CAD">CAD</option>
                        </select>
                    </dd>
                </dl>
                
                <div class="righttext">
                    <input type="submit" name="update_goal" value="', $txt['smf2donations_update_goal'], '" class="button_submit" />
                    <input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '" />
                </div>
            </form>
        </div>
    </div>';
    
    // Goals History
    if (!empty($context['goals_history'])) {
        echo '
        <div class="cat_bar">
            <h3 class="catbg">', $txt['smf2donations_goals_history'], '</h3>
        </div>
        <div class="windowbg">
            <div class="content">
                <table class="table_grid">
                    <thead>
                        <tr class="catbg">
                            <th>', $txt['smf2donations_month'], '</th>
                            <th>', $txt['smf2donations_goal'], '</th>
                            <th>', $txt['smf2donations_raised'], '</th>
                            <th>', $txt['smf2donations_progress'], '</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($context['goals_history'] as $goal) {
            $percentage = $goal['goal_amount'] > 0 ? ($goal['amount_raised'] / $goal['goal_amount']) * 100 : 0;
            $status_class = $percentage >= 100 ? 'success' : ($percentage >= 50 ? 'warning' : 'error');
            
            echo '
                        <tr class="windowbg2">
                            <td>', date('F Y', strtotime($goal['month'] . '-01')), '</td>
                            <td>', number_format($goal['goal_amount'], 2), ' ', $goal['currency_code'], '</td>
                            <td>', number_format($goal['amount_raised'], 2), ' ', $goal['currency_code'], '</td>
                            <td>
                                <div class="progress-mini">
                                    <div class="progress-fill-mini ', $status_class, '" style="width: ', min(100, $percentage), '%"></div>
                                </div>
                                <span class="progress-text-mini">', round($percentage, 1), '%</span>
                            </td>
                        </tr>';
        }
        
        echo '
                    </tbody>
                </table>
            </div>
        </div>';
    }
}
function template_smf2donations_history()
{
    global $context, $txt, $scripturl;
    
    echo '
    <div class="cat_bar">
        <h3 class="catbg">
            <img src="', $GLOBALS['settings']['images_url'], '/admin/logs.png" alt="" class="icon" />
            ', $txt['smf2donations_admin_history'], '
        </h3>
    </div>';
    
    if (!empty($context['donations'])) {
        echo '
        <div class="windowbg">
            <div class="content">
                ', $context['page_index'], '
                <table class="table_grid">
                    <thead>
                        <tr class="catbg">
                            <th>ID</th>
                            <th>', $txt['smf2donations_member'], '</th>
                            <th>', $txt['smf2donations_amount'], '</th>
                            <th>', $txt['smf2donations_currency'], '</th>
                            <th>', $txt['smf2donations_transaction_id'], '</th>
                            <th>', $txt['smf2donations_payer_email'], '</th>
                            <th>', $txt['smf2donations_date'], '</th>
                            <th>', $txt['smf2donations_payment_status'], '</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($context['donations'] as $donation) {
            $member_name = !empty($donation['real_name']) ? $donation['real_name'] : ($donation['is_anonymous'] ? $txt['smf2donations_anonymous_donor'] : 'Guest #' . $donation['member_id']);
            
            echo '
                        <tr class="windowbg2">
                            <td>', $donation['id_donation'], '</td>
                            <td>', $member_name, '</td>
                            <td>', number_format($donation['amount'], 2), '</td>
                            <td>', $donation['currency_code'], '</td>
                            <td><span class="smalltext">', $donation['transaction_id'], '</span></td>
                            <td><span class="smalltext">', $donation['payer_email'], '</span></td>
                            <td>', timeformat($donation['date_donated']), '</td>
                            <td><span class="success">✓ ', $donation['payment_status'], '</span></td>
                        </tr>';
        }
        
        echo '
                    </tbody>
                </table>
                ', $context['page_index'], '
            </div>
        </div>';
    } else {
        echo '
        <div class="windowbg">
            <div class="content">
                <p>', $txt['smf2donations_no_history'], '</p>
            </div>
        </div>';
    }
}
function template_smf2donations_import()
{
    global $context, $txt, $scripturl;
    
    echo '
    <div class="cat_bar">
        <h3 class="catbg">
            <img src="', $GLOBALS['settings']['images_url'], '/admin/package_ops.png" alt="" class="icon" />
            ', $txt['smf2donations_admin_import'] ?? 'Import Legacy Donations', '
        </h3>
    </div>';
    
    // Show completion message if import is done
    if (!empty($context['import_complete'])) {
        echo '
        <div class="infobox">
            <strong>Import Complete!</strong><br />
            Successfully imported ', $context['import_stats']['imported'], ' donation records.
            <ul>
                <li>Total Records Found: ', $context['import_stats']['total_found'], '</li>
                <li>Successfully Imported: ', $context['import_stats']['imported'], '</li>
                <li>Skipped (Duplicates): ', $context['import_stats']['skipped'], '</li>
                <li>Errors: ', $context['import_stats']['errors'], '</li>
            </ul>';
        
        if (!empty($context['import_stats']['error_messages'])) {
            echo '<br /><strong>Error Details:</strong><ul>';
            foreach ($context['import_stats']['error_messages'] as $error) {
                echo '<li style="color: red;">', htmlspecialchars($error), '</li>';
            }
            echo '</ul>';
        }
        
        echo '
        </div>';
        return;
    }
    
    echo '
    <div class="windowbg">
        <div class="content">
            <p>This tool will import donation data from your existing <strong>treas_donations</strong> table into the new SMF2Donations system.</p>';
    
    // Check if source table exists
    if (!$context['source_table_exists']) {
        echo '
            <div class="errorbox">
                <strong>Source table not found!</strong><br />
                The table <em>treas_donations</em> was not found in your database. 
                Make sure you have the correct table name or that your legacy donation system is installed.
            </div>';
    } else {
        echo '
            <div class="infobox">
                <strong>Source table found!</strong><br />
                Found <strong>', $context['source_record_count'], '</strong> records in the treas_donations table.';
        
        if (!empty($context['source_date_range'])) {
            echo '<br />Date range: ', timeformat($context['source_date_range']['earliest']), ' to ', timeformat($context['source_date_range']['latest']);
        }
        
        echo '
            </div>';
        
        // Show existing SMF2Donations data
        echo '
            <h4>Current SMF2Donations Data:</h4>
            <ul>
                <li><strong>Total Donations:</strong> ', $context['existing_stats']['total_donations'], '</li>
                <li><strong>Total Amount:</strong> , number_format($context['existing_stats']['total_amount'], 2), '</li>
                <li><strong>Unique Transactions:</strong> ', $context['existing_stats']['unique_txns'], '</li>
            </ul>';
        
        // Show preview if requested
        if (!empty($context['preview_data'])) {
            echo '
            <h4>Preview of Data to Import (Latest 10 records):</h4>
            <table class="table_grid">
                <thead>
                    <tr class="catbg">
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Transaction</th>
                        <th>Amount</th>
                        <th>Currency</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Email</th>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>';
            
            foreach ($context['preview_data'] as $row) {
                echo '
                    <tr class="windowbg2">
                        <td>', $row['id'], '</td>
                        <td>', $row['user_id'], '</td>
                        <td><span class="smalltext">', $row['txn_id'], '</span></td>
                        <td>', $row['amount'], '</td>
                        <td>', $row['currency'], '</td>
                        <td>', $row['status'], '</td>
                        <td>', !empty($row['date']) ? timeformat($row['date']) : 'N/A', '</td>
                        <td><span class="smalltext">', $row['email'], '</span></td>
                        <td>', $row['name'], '</td>
                    </tr>';
            }
            
            echo '
                </tbody>
            </table>';
        }
        
        // Action buttons
        echo '
            <hr class="hrcolor" />
            <div class="righttext">';
        
        if (empty($context['preview_data'])) {
            echo '
                <a href="', $scripturl, '?action=admin;area=smf2donations_import;sa=preview" class="button_submit">Preview Data</a>';
        } else {
            echo '
                <form action="', $scripturl, '?action=admin;area=smf2donations_import;sa=import" method="post" style="display: inline;">
                    <input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '" />
                    <input type="submit" name="confirm_import" value="Import Data" class="button_submit" 
                           onclick="return confirm(\'Are you sure you want to import all donation data? This cannot be undone.\');" />
                </form>
                <a href="', $scripturl, '?action=admin;area=smf2donations_import" class="button_submit">Cancel</a>';
        }
        
        echo '
            </div>';
    }
    
    echo '
        </div>
    </div>';
    
    // Warning box
    echo '
    <div class="cat_bar">
        <h3 class="catbg">Important Notes</h3>
    </div>
    <div class="windowbg">
        <div class="content">
            <div class="warningbox">
                <ul>
                    <li><strong>Backup Recommended:</strong> Always backup your database before importing data.</li>
                    <li><strong>Duplicate Prevention:</strong> Existing transaction IDs will be skipped to prevent duplicates.</li>
                    <li><strong>Member Matching:</strong> The importer will try to match donors by user ID first, then email address.</li>
                    <li><strong>Anonymous Donations:</strong> Donations without matching members will be marked as anonymous.</li>
                    <li><strong>Goal Updates:</strong> Monthly goals will be automatically updated with imported totals.</li>
                    <li><strong>Safe Re-run:</strong> You can safely run this import multiple times - duplicates will be skipped.</li>
                </ul>
            </div>
        </div>
    </div>';
}

?>