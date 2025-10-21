# TODO List for Stock Deduction on Order Placement

## Completed Tasks
- [x] Add stock validation in OrderController::store() before creating the order
- [x] Implement stock deduction after successful order creation using database transactions
- [x] Handle insufficient stock errors for both admin POS and frontend flows

## Pending Tasks
- [ ] Test order placement to verify stock deduction works correctly
- [ ] Test insufficient stock scenarios to ensure proper error handling
- [ ] Consider implementing optimistic locking or row-level locking for concurrent order placements to prevent race conditions
- [ ] Update frontend cart validation to check stock availability before allowing checkout
- [ ] Add stock management features (e.g., low stock alerts, restocking notifications)
