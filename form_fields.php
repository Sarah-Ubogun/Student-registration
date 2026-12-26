<?php
function value(array $values, string $field): string
{
    return htmlspecialchars($values[$field] ?? "");
}

function options(array $choices, string $selected): void
{
    echo '<option value="">Choose</option>';
    foreach ($choices as $choice) {
        $mark = $choice === $selected ? " selected" : "";
        echo "<option$mark>$choice</option>";
    }
}
?>
<p>First name: <input name="first_name" maxlength="30" value="<?php echo value($values, "first_name"); ?>"></p>
<p>Middle name (optional): <input name="middle_name" maxlength="30" value="<?php echo value($values, "middle_name"); ?>"></p>
<p>Last name: <input name="last_name" maxlength="30" value="<?php echo value($values, "last_name"); ?>"></p>
<p>Gender: <select name="gender"><?php options(GENDERS, $values["gender"] ?? ""); ?></select></p>
<p>Date of birth: <input type="date" name="date_of_birth" value="<?php echo value($values, "date_of_birth"); ?>"></p>
<p>Email: <input type="email" name="email" maxlength="100" value="<?php echo value($values, "email"); ?>"></p>
<p>Phone: <input name="phone" maxlength="16" value="<?php echo value($values, "phone"); ?>"></p>
<p>Department: <select name="department"><?php options(DEPARTMENTS, $values["department"] ?? ""); ?></select></p>
<p>Class: <input name="class" maxlength="10" value="<?php echo value($values, "class"); ?>"></p>