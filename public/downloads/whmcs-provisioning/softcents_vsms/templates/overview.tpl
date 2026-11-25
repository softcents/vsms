<div class="softcents-vsms-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:22px;margin-bottom:20px;box-shadow:0 2px 10px rgba(15,23,42,0.04);">
    {if $error_message}
        <div class="alert alert-warning" style="margin-bottom:16px;">
            <strong>Notice:</strong> {$error_message|escape}
        </div>
    {/if}

    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid #f1f5f9;margin-bottom:18px;">
        <div>
            <h3 style="margin:0 0 4px 0;font-size:18px;font-weight:700;color:#0f172a;">
                Voice SMS Account Overview
            </h3>
            <div style="font-size:13px;color:#64748b;">
                Platform: <strong>{$vsms_portal_host|escape}</strong>
                {if $vsms_username} &bull; Username: <code>{$vsms_username|escape}</code>{/if}
            </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
            {if $vsms_status eq 'approved'}
                <span class="label label-success badge badge-success" style="padding:6px 12px;font-size:12px;">Active</span>
            {elseif $vsms_status eq 'banned'}
                <span class="label label-danger badge badge-danger" style="padding:6px 12px;font-size:12px;">Suspended</span>
            {elseif $vsms_status}
                <span class="label label-warning badge badge-warning" style="padding:6px 12px;font-size:12px;">{$vsms_status|escape|ucfirst}</span>
            {/if}

            {if $sso_available}
                <a href="clientarea.php?action=productdetails&amp;id={$serviceid}&amp;modop=custom&amp;a=ssoLogin" target="_blank" class="btn btn-success" style="font-weight:600;">
                    <i class="fas fa-sign-in-alt fa fa-external-link"></i> Login to Voice SMS Portal
                </a>
            {else}
                <a href="{$vsms_portal_url|escape}" target="_blank" class="btn btn-primary" style="font-weight:600;">
                    <i class="fas fa-external-link-alt fa fa-external-link"></i> Open Voice SMS Portal
                </a>
            {/if}
        </div>
    </div>

    <div class="row" style="margin-bottom:12px;">
        <div class="col-sm-4" style="margin-bottom:12px;">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px;">
                <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Wallet Balance</div>
                <div style="font-size:22px;font-weight:700;color:#059669;margin-top:4px;">{$vsms_balance|number_format:2} BDT</div>
            </div>
        </div>
        <div class="col-sm-4" style="margin-bottom:12px;">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px;">
                <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Tariff &amp; Pulse Rate</div>
                <div style="font-size:16px;font-weight:700;color:#0f172a;margin-top:4px;">{$vsms_pulse_rate|number_format:2} BDT / {$vsms_pulse_duration}s</div>
                {if $vsms_tariff_name}
                    <div style="font-size:12px;color:#64748b;margin-top:2px;">{$vsms_tariff_name|escape}</div>
                {/if}
            </div>
        </div>
        <div class="col-sm-4" style="margin-bottom:12px;">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px;">
                <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:0.04em;">Account Type</div>
                <div style="font-size:16px;font-weight:700;color:#0f172a;margin-top:4px;">{$vsms_type_label|escape}</div>
                {if $vsms_email}
                    <div style="font-size:12px;color:#64748b;margin-top:2px;">{$vsms_email|escape}</div>
                {/if}
            </div>
        </div>
    </div>

    {if $vsms_callers && count($vsms_callers) > 0}
        <div style="margin-top:10px;">
            <div style="font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.04em;">Assigned Caller IDs (CLI)</div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                {foreach from=$vsms_callers item=caller}
                    <span style="display:inline-block;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:6px;padding:4px 10px;font-size:12px;font-weight:600;">
                        {$caller.caller_name|escape} ({$caller.caller_number|escape})
                    </span>
                {/foreach}
            </div>
        </div>
    {/if}
</div>
