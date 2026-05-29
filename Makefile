dev: 
	cd wp-content/plugins/modele/frontend && npm run dev

dev-react: 
	cd wp-content/plugins/modele/frontend-react && bun run dev

build: 
	cd wp-content/plugins/modele/frontend && npm run build

zip:
	@echo "Creating plugin archive..."
	@cd wp-content/plugins/modele && zip -r ../../../zip/modele-$(shell date +%Y%m%d-%H%M%S).zip \
		. \
		-x "node_modules/*" \
		-x ".git/*" \
		-x ".idea/*" \
		-x "frontend/*" \
		-x "Todos.md" \
		-x ".DS_Store" \
		-x "package.json" \
		-x "package-lock.json"
	@echo "Plugin zip created: modele-$(shell date +%Y%m%d-%H%M%S).zip"

x-zip:
	@echo "Deleting all modele-*.zip files..."
	@rm -f zip/modele-*.zip
	@echo "Cleanup complete!"

.PHONY: dev build zip clean-zip
	
