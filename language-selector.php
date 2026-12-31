<div class="language-selector">
    <label for="language">🌐</label>

    <select
        id="language"
        onchange="window.location.href='?lang=' + this.value"
    >
        <option value="en" <?= $lang === "en" ? "selected" : "" ?>>
            English
        </option>

        <option value="si" <?= $lang === "si" ? "selected" : "" ?>>
            සිංහල
        </option>

        <option value="ta" <?= $lang === "ta" ? "selected" : "" ?>>
            தமிழ்
        </option>
    </select>
</div>

<style>
.language-selector {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.language-selector select {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}
</style>