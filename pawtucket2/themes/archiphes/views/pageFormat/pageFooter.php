			<div class="clearfix"></div>
			</div></div>
		</div></div></div>
		<footer id="footer" class="archiphes-footer" role="contentinfo">
			<div class="container">
				<div class="archiphes-footer-logos" aria-label="Institutional logos">
					<img src="/themes/<?= htmlspecialchars(__CA_THEME__, ENT_QUOTES, 'UTF-8'); ?>/assets/pawtucket/graphics/footer/iphes.png" alt="IPHES-CERCA">
					<img src="/themes/<?= htmlspecialchars(__CA_THEME__, ENT_QUOTES, 'UTF-8'); ?>/assets/pawtucket/graphics/footer/cerca.png" alt="CERCA">
					<img src="/themes/<?= htmlspecialchars(__CA_THEME__, ENT_QUOTES, 'UTF-8'); ?>/assets/pawtucket/graphics/footer/ministerio.jpg" alt="Ministerio de Ciencia e Innovación">
					<img src="/themes/<?= htmlspecialchars(__CA_THEME__, ENT_QUOTES, 'UTF-8'); ?>/assets/pawtucket/graphics/footer/maria-de-maeztu.png" alt="Excelencia María de Maeztu · Agencia Estatal de Investigación">
				</div>
				<div class="archiphes-footer-info">
					<p>Site distributed under Creative Commons CC BY-NC 4.0 licence · Made by Brice Lebrun</p>
					<p>Fundació Institut Català de Paleoecologia Humana i Evolució Social (IPHES-CERCA) · CIF: G43783752 · Zona Educacional, 4, Campus Sescelades URV (Edifici W3), 43007 Tarragona (España) · <a href="mailto:info@iphes.cat">info@iphes.cat</a> · <a href="tel:+34977943003">(+34) 977 943 003</a></p>
					<p>Consultation requests process the information you submit. The site uses no advertising or analytics cookies.</p>
					<p><a href="https://www.iphes.cat/use-conditions">Use conditions</a> · <a href="https://www.iphes.cat/legal-note">Legal notice</a> · <a href="https://www.iphes.cat/node/80">Privacy information</a> · Third-party links are governed by their respective websites.</p>
				</div>
			</div>
		</footer>
		<?= TooltipManager::getLoadHTML(); ?>
		<div id="caMediaPanel" role="complementary"><div id="caMediaPanelContentArea"></div></div>
		<script>
		var caMediaPanel;
		jQuery(document).ready(function () {
			if (caUI.initPanel) {
				caMediaPanel = caUI.initPanel({
					panelID: 'caMediaPanel',
					panelContentID: 'caMediaPanelContentArea',
					exposeBackgroundColor: '#FFFFFF',
					exposeBackgroundOpacity: 0.7,
					panelTransitionSpeed: 400,
					allowMobileSafariZooming: true,
					mobileSafariViewportTagID: '_msafari_viewport',
					closeButtonSelector: '.close'
				});
			}
		});
		</script>
		<?= $this->render('Cookies/banner_html.php'); ?>
	</body>
</html>
