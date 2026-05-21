        </div><!-- .adm-body -->
    </main>
</div>
<script>
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
});
// Flash auto-hide
const f = document.querySelector('.adm-flash');
if (f) setTimeout(() => { f.style.opacity='0'; f.style.transition='opacity 0.5s'; setTimeout(()=>f.remove(),500); }, 3500);
</script>
</body>
</html>
