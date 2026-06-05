<div class="wrap">
    <h1>Widget Configuration</h1>
    <form method="post" action="options.php">
        <?php settings_fields('qq_chatbot_options'); ?>
        <table class="form-table">
            <tr>
                <th><label for="qq_company_name">Company Name</label></th>
                <td><input type="text" id="qq_company_name" name="qq_chatbot_company_name" value="<?php echo esc_attr(qq_get_company_name()); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="qq_accent_color">Accent Color</label></th>
                <td><input type="color" id="qq_accent_color" name="qq_chatbot_accent_color" value="<?php echo esc_attr(qq_get_accent_color()); ?>"></td>
            </tr>
        </table>
        <?php submit_button('Save Settings'); ?>
    </form>
</div>
