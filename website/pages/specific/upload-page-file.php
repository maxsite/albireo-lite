<?php if (!defined('BASE_DIR')) exit('No direct script access allowed');
/**

title: Upload page file
slug: upload-page-file
description: Upload page file
type: system
head-meta[robots]: noindex
parser: -
compress: +
use.alpine: +

user-level: admin
no-user-access: +

**/
?>

<h1>Upload page file</h1>

<div x-data="{ ...albireoForm(), isDropping: false, files: [], updateFiles() { this.files = Array.from(this.$refs.fileInput.files).map(f => f.name); }, handleDrop(e) { this.isDropping = false; const dt = new DataTransfer(); const allowed = ['md']; for (const file of e.dataTransfer.files) { const ext = file.name.split('.').pop().toLowerCase(); if (allowed.includes(ext)) dt.items.add(file); } this.$refs.fileInput.files = dt.files; this.updateFiles(); } }" class="mar30-tb">

    <p x-show="!result || hasErrors" class="t-bold t-center">Select a files and submit the form.</p>

    <form method="post" autocomplete="off" x-show="!result || hasErrors" x-transition x-ref="form" @submit.prevent="submitForm('<?= REQUEST_AJAX ?>')">
        <?= METHOD_AJAX . CSRF . formHandler('uploadPageFile_handler') ?>

        <div class="bor2 bor-dashed bor-gray300 rounded10 pad30 t-center cursor-pointer transition-duration200" :class="{ 'drop-zone--active': isDropping }" @dragover.prevent="isDropping = true" @dragleave.prevent="isDropping = false" @drop.prevent="handleDrop($event)" @click="$refs.fileInput.click()">
            <input type="file" name="fileselect[]" multiple="multiple" accept=".md" x-ref="fileInput" x-init="$el.value = ''" style="display: none;" @change="updateFiles()">

            <div x-show="files.length === 0">
                <span class="bi-cloud-arrow-up t200"></span>
                <p class="mar10-t">Drag .md files here or click to select</p>
            </div>

            <div x-show="files.length > 0" x-cloak>
                <p class="t-bold">Files selected (<span x-text="files.length"></span>):</p>

                <ul class="b-inline t-left marker-decimal mar0-t">
                    <template x-for="name in files" :key="name">
                        <li x-text="name"></li>
                    </template>
                </ul>

                <div class="mar10-t t-gray500">Click or drag others to replace</div>
            </div>
        </div>

        <div class="mar20-tb t-center">
            <button class="button bi-cloud-arrow-up" type="submit" :disabled="files.length === 0">Upload</button>
        </div>
    </form>

    <div x-ref="result"></div>
</div>
