<div class="grid">
    <?php for($i = 0; $i < 8; $i++): ?>
        <div class="grid-item">
            <div class="grid-item__inner">
                <div class="grid-item__inner__content">
                    <span class="intro-number"><?php echo $i +1; ?></span>
                    <span class="intro-title">Investment banking</span>
                    <ul class="content-list" aria-label="list of content links">
                        <?php for($a = 0; $a < 8; $a++): ?>
                        <li>
                            <a href="#">Industry models</a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>
        </div> 
    <?php endfor; ?>
</div>