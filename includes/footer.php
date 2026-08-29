    </div><!-- /.container-fluid -->
</main><!-- /.main-content -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<!-- App JS -->
<script src="<?= url('assets/js/app.js') ?>"></script>

<?php if (isset($pageScripts) && is_array($pageScripts)): ?>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= url($script) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
