from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context()
    page = context.new_page()

    try:
        # 1. Login
        print("Logging in...")
        page.goto("http://localhost:8080/index.php")
        page.fill('input[name="username"]', "admin")
        page.fill('input[name="password"]', "admin1234")
        page.click('button[type="submit"]')
        expect(page).to_have_url("http://localhost:8080/dashboard.php")
        print("Login successful.")

        # 2. Verify products-add.php
        print("Verifying products-add.php...")
        page.goto("http://localhost:8080/products-add.php")
        expect(page.locator('label:has-text("Purchase Date")')).to_be_visible()
        expect(page.locator('label:has-text("Expiration Date")')).to_be_visible()
        page.screenshot(path="jules-scratch/verification/01_products_add.png")
        print("Screenshot for products-add.php taken.")

        # 3. Verify stock-movement.php modal
        print("Verifying stock-movement.php...")
        page.goto("http://localhost:8080/stock-movement.php")
        page.click('button:has-text("Record Movement")')
        expect(page.locator("#stockMovementModal")).to_be_visible()
        page.select_option('select[name="movement_type"]', 'in')
        expect(page.locator("#stockInDetails")).to_be_visible()
        expect(page.locator('label:has-text("Unit Cost")')).to_be_visible()
        page.screenshot(path="jules-scratch/verification/02_stock_movement_modal.png")
        print("Screenshot for stock-movement.php taken.")

        # 4. Verify products-view.php
        print("Verifying products-view.php...")
        # Assuming product with ID 26 exists and has specifications/batches
        page.goto("http://localhost:8080/products-view.php?id=26")
        expect(page.locator("h2:has-text('Product Details')")).to_be_visible()
        page.screenshot(path="jules-scratch/verification/03_products_view_collapsed.png")
        print("Screenshot for products-view.php (collapsed) taken.")

        # Click to expand batches
        page.click('tr[data-bs-target="#batches-for-spec-1"]')
        expect(page.locator("#batches-for-spec-1")).to_be_visible()
        page.screenshot(path="jules-scratch/verification/04_products_view_expanded.png")
        print("Screenshot for products-view.php (expanded) taken.")

        # 5. Verify sales-new.php
        print("Verifying sales-new.php...")
        page.goto("http://localhost:8080/sales-new.php")
        expect(page.locator("h2:has-text('New Sale')")).to_be_visible()
        expect(page.locator("#productGrid")).to_be_visible()
        page.screenshot(path="jules-scratch/verification/05_sales_new.png")
        print("Screenshot for sales-new.php taken.")

    except Exception as e:
        print(f"An error occurred: {e}")
        page.screenshot(path="jules-scratch/verification/error.png")

    finally:
        browser.close()

with sync_playwright() as playwright:
    run(playwright)