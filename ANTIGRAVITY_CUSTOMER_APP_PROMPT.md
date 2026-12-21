# Antigravity task — fix and verify the ALLZONE customer app

Work directly in `C:\xampp\htdocs\allzone`. The customer app is the existing Expo/React Native project under `mobile-app/`. Implement the fixes, run the app, and provide test evidence. The deliverable is a working customer shopping journey from browsing through post-purchase support.

## Scope and starting point

- Cover guest and signed-in customer journeys. Keep seller, admin and rider portals outside this task. Preserve the existing ALLZONE design, languages, product data, pricing rules and backend compatibility. Only change shared Laravel code when a customer-facing defect requires it.
- Start from the local working copy. The root Git ignore rule excludes `mobile-app/`. Make sure your delivered patch or source handoff actually contains the mobile changes, including relevant tests and lockfile updates. Exclude credentials, node_modules, caches and generated bundles.
- Read `mobile-app/AGENTS.md`, `App.tsx`, `src/context/AppContext.tsx`, `src/api/{client,endpoints}.ts`, `src/types/api.ts`, the customer/public screens and their shared components. Trace each flow into `routes/api_v1.php`, the V1 controllers, and the actual services/actions they invoke. Use the installed Expo SDK's matching documentation. Preserve working navigation paths.
- Baseline from the audit: TypeScript and all three Expo JS exports passed. In a phone-sized Chrome viewport, the React Native web bundle loaded real categories, catalog prices and product detail. Authenticated checkout, real-device behavior and payment settlement still need verification. Use local seeded accounts and the gateway sandbox for mutations. Use production only for read-only comparisons.

## 1. Fix checkout and payment recovery first

1. Trace `CartCheckoutScreen.tsx` from place-order through cart refresh. It sets the pending payment, then reloads the cart. Laravel's `PlaceOrderAction` deletes active cart items, and the screen's early empty-cart return hides the payment modal. Keep the pending order accessible independently of the cart. Handle payment-link launch failure, browser return, cancel, retry, backgrounding and app restart. Read payment status from the server. Resume the existing unpaid order.
2. Prevent repeated submission. The client lacks a stable `X-Idempotency-Key`; the controller generates a different fallback per request. Trace how the order action uses the key. Persist one key for retries of the same checkout attempt, guard double taps, and distinguish a genuinely new checkout. Verify a lost response after order creation cannot produce a second order or charge.
3. Quote the selected address. The current screen requests `checkoutSummary(addrList[0]?.id)` even after another address is selected. Handle address addition, deletion, default selection and stale responses. Refresh the quote after quantity, coupon or address changes. Disable submission while required data is invalid.
4. Treat the server's supported payment methods, eligibility, discount, fees and payable total as authoritative. The screen hardcodes COD/online, ₹499, ₹40 and an 18% tax estimate. Check wallet eligibility, unavailable COD, free-delivery threshold and the actual tax breakdown. Show a clearly labelled estimate when the server cannot quote a guest cart. Verify apply/remove coupon, rejected/expired coupon and reopening an already-discounted cart.

## 2. Fix guest data, authentication and customer state

1. In `AppContext.tsx`, guest sync currently swallows individual API failures and clears the complete list. Wishlist sync uses toggle, which removes an already-saved item. Merge to a desired final state. Keep failed or uncertain items recoverable. Handle partial success, lost responses and a second login without adding duplicate quantities. Preserve data already stored by older app versions.
2. Check email/phone login against the real controller, registration, duplicate-account validation, forgot/reset password, invalid/expired OTP, logout and cold-start session restore. Keep production reset codes out of app messages. Handle expired sessions consistently. Return users to the cart or action that prompted login. Test logout then login as a second customer on the same device, including a slow response from the first session.
3. Hydrate cart and wishlist from the authenticated customer's server state. `AppHeader.tsx` forces the signed-in cart badge to zero; `CommonUI.tsx` starts the signed-in heart at false and ignores the toggle response's `in_wishlist`. Keep cards, product detail, header, wishlist and cart consistent across tabs, variants and relaunches. Handle partial failure of “move to cart.”
4. Exercise account/profile editing, saved addresses, postal-code and phone validation, default address and checkout selection. Match the controller's returned fields. Distinguish load errors from a genuinely empty address book or profile. Confirm success after refresh.

## 3. Make storefront content match the actual data

1. Fix two observed mismatches. Live product 6 returned `brand_name: Generic`; its card read `item.brand` and showed ALLZONE. Its recommendations endpoint returned four entries in top-level `similar`; `ProductDetailScreen.tsx` reads `rec.data?.similar`. Verify each recommendation renders its own image, price and navigable product slug. Add small contract tests for both shapes.
2. Check home banners, promo targets, categories/subcategories, brands, deals, best sellers, recommended products, search and pagination. Home currently replaces best sellers with page one of the ordinary catalog. Several banner and “View All” taps open the generic catalog. Use the appropriate configured destinations and datasets. Preserve filters on subsequent pages. Test two fast searches with responses arriving out of order.
3. Remove unsupported commercial claims. The product API and UI can show 4.5 for zero reviews. Seller verification/assurance is currently populated unconditionally in the product response. Sale countdowns can default to midnight without a campaign deadline. Show unrated, verified, discounted, returnable and time-limited states only when the corresponding business data supports them.
4. Verify product variants, SKU, image gallery, selected price/MRP, availability, quantity, seller/store links and descriptions against actual products. Exercise an out-of-stock variant and a missing/deactivated product. Product detail currently renders a loading screen whenever product is null, including after a failed request. Give missing, failed and loading requests distinct states with working navigation/retry.
5. Check pincode serviceability and COD for the actual product and location. The backend standard fallback reports serviceable with a fixed ETA; the UI sets success on any 200 and interprets a missing fee as free. Use the available delivery source. Represent unsupported or unknown results accurately. Compare a supported, unsupported and malformed pincode.
6. Check public store detail, CMS pages, contact information, form validation, header, drawer, back behavior, pull-to-refresh and links on a narrow phone screen. Load company details and configurable branding consistently. Display useful retry feedback for failed requests. Keep valid empty states separate from network failures.

## 4. Fix post-purchase flows

1. Load all order-history pages. Match the tracking timeline to Laravel's status enum; processing and refunded currently fall back to the first step. Verify multi-package tracking, item links, AWB, address, payment status, totals and any unavailable tracking data against the returned order.
2. Exercise cancellation and return against the controller's eligibility and reason rules. Test eligible, ineligible, already-requested and repeated-tap cases. Refresh list and detail after each successful action; show the server's rejection without reporting success.
3. The notifications API returns `event_key, content, sent_at`. The screen expects title/message/body, created_at and read_at. Inspect a real local notification record, map its contents and timestamp, and verify each filter. Only show unread state if the backend supports it. Test both a populated inbox and a failed request.

## 5. Acceptance and delivery

Use a local test customer with two addresses, existing wishlist and cart contents, sufficient/insufficient wallet balances, and enough orders to exercise pagination. Use a product with different variant prices and stock, a product without reviews, expired/valid coupons, and a configurable banner. Create isolated fixtures where necessary.

| Required scenario | Passing evidence |
|---|---|
| Guest → login with partial sync failure → retry → relaunch | Every confirmed cart quantity and wishlist membership matches the intended state; unsynced entries remain recoverable. |
| Address A → B, apply and remove coupon, switch payment option | Selected address, quote, payment eligibility and order receipt agree with the backend. |
| COD checkout; sandbox online success, cancel, failure, retry and lost response | Trace the order number and payment status for each case. Retrying the same attempt reuses the order. Payment remains accessible after the cart empties. |
| Browse → filter → page two → variant → cart → wishlist | Prices, stock, brand, images, badges and navigation match the API; empty, offline and 404 states are usable. |
| Orders, notifications and support | A later-page order opens; tracking and eligible actions survive refresh; notifications display actual content/time; contact form succeeds and reports validation failures. |
| Account switch, expired session and app restart | Correct customer's profile, addresses, cart, wishlist, orders and notifications appear after each transition. |

Run TypeScript, Expo lint and relevant customer/backend regression tests. Resolve customer-app lint issues by cause. Re-export Android, iOS and web, run the customer app on an Android device or emulator, and exercise the web build at phone width. Record iOS runtime coverage separately when a simulator/device is available. Distinguish JS export success from native installation and payment verification.

Deliver the actual changes and one concise report with issue, root cause, changed files, exact verification performed and outcome. List any blocked scenario with its missing dependency, such as a sandbox callback or test device. Confirm the app in the test evidence is the React Native customer app from this folder.
