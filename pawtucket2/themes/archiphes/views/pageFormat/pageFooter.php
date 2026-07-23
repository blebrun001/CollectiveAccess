			<div class="clearfix"></div>
			</div></div>
		</div></div></div>
		<footer id="footer" class="archiphes-footer" role="contentinfo">
			<div class="container">
				<div class="row">
					<div class="col-sm-7">
						<strong>Fundació Institut Català de Paleoecologia Humana i Evolució Social (IPHES-CERCA)</strong>
						<p>CIF: G43783752<br>
						Zona Educacional, 4 – Campus Sescelades URV (Edifici W3)<br>
						43007 Tarragona, Spain</p>
					</div>
					<div class="col-sm-5">
						<p><a href="tel:+34977943003">(+34) 977 943 003</a><br>
						<a href="mailto:info@iphes.cat">info@iphes.cat</a></p>
						<ul class="list-inline archiphes-legal-links">
							<li><a href="https://www.iphes.cat/use-conditions">Use conditions</a></li>
							<li><a href="https://www.iphes.cat/legal-note">Legal notice</a></li>
							<li><a href="https://www.iphes.cat/node/80">Privacy policy</a></li>
						</ul>
					</div>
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
