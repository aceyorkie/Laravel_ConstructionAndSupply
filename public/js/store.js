/**
 * Construction & Supply Management System - Shared Front-End Store & Utilities
 * Uses browser localStorage to persist sample data and demonstrate CRUD interactions.
 */
(function (window) {
    'use strict';

    const STORAGE_KEY = 'cs_erp_phase1_v1';

    const PRODUCT_CATEGORIES = [
        'Cement',
        'Steel Bars',
        'Lumber',
        'Roofing Materials',
        'Plumbing Materials',
        'Electrical Supplies',
        'Paints and Finishing',
        'Hardware and Tools',
        'Aggregates',
        'Construction Equipment',
        'Other Supplies'
    ];

    const UNITS_OF_MEASUREMENT = [
        'Bag',
        'Piece',
        'Length',
        'Sheet',
        'Roll',
        'Box',
        'Gallon',
        'Liter',
        'Cu.m.',
        'Set',
        'Pair',
        'Sack'
    ];

    const DEFAULT_COMPANY = {
        name: 'BuildCore Construction & Supply',
        tagline: 'Quality Materials & Hardware Depot',
        address: 'Lot 14 Block 3, McArthur Highway, Brgy. San Isidro, City of San Fernando, Pampanga',
        phone: '(045) 961-4820 / +63 917 842 1900',
        email: 'purchasing@buildcoresupply.ph',
        tin: '248-910-532-000',
        warehouseAddress: 'Warehouse B, McArthur Highway, Brgy. San Isidro, San Fernando, Pampanga'
    };

    const SEED_DATA = {
        company: DEFAULT_COMPANY,
        settings: {
            currency: 'PHP',
            dateFormat: 'DD/MM/YYYY',
            defaultTaxRate: 12,
            lowStockAlerts: true,
            orderStatusAlerts: true,
            compactTables: false
        },
        products: [
            {
                id: 'PRD-1001',
                sku: 'CEM-POR-40K',
                name: 'Portland Cement Type 1 (40kg)',
                category: 'Cement',
                unit: 'Bag',
                quantity: 420,
                minStock: 100,
                unitCost: 215.00,
                sellingPrice: 255.00,
                description: 'High-strength Type 1 Portland cement suitable for general concrete construction, slabs, and masonry works.'
            },
            {
                id: 'PRD-1002',
                sku: 'CEM-POZ-40K',
                name: 'Pozzolan Cement (40kg)',
                category: 'Cement',
                unit: 'Bag',
                quantity: 65,
                minStock: 80,
                unitCost: 205.00,
                sellingPrice: 242.00,
                description: 'Blended hydraulic cement ideal for plastering, hollow block laying, and finishing works.'
            },
            {
                id: 'PRD-1003',
                sku: 'STL-DEF-10M',
                name: 'Deformed Steel Bar 10mm x 6m (Grade 40)',
                category: 'Steel Bars',
                unit: 'Length',
                quantity: 680,
                minStock: 150,
                unitCost: 152.00,
                sellingPrice: 185.00,
                description: 'Standard 10mm corrugated rebar for residential beams, stirrups, and wall reinforcement.'
            },
            {
                id: 'PRD-1004',
                sku: 'STL-DEF-12M',
                name: 'Deformed Steel Bar 12mm x 6m (Grade 40)',
                category: 'Steel Bars',
                unit: 'Length',
                quantity: 45,
                minStock: 100,
                unitCost: 218.00,
                sellingPrice: 265.00,
                description: '12mm structural deformed steel bar for columns, footings, and slab reinforcement.'
            },
            {
                id: 'PRD-1005',
                sku: 'STL-DEF-16M',
                name: 'Deformed Steel Bar 16mm x 6m (Grade 60)',
                category: 'Steel Bars',
                unit: 'Length',
                quantity: 0,
                minStock: 60,
                unitCost: 395.00,
                sellingPrice: 465.00,
                description: 'Heavy-duty 16mm high-tensile rebar for multi-storey structural framing.'
            },
            {
                id: 'PRD-1006',
                sku: 'LUM-PLY-012',
                name: 'Ordinary Plywood 1/2" x 4ft x 8ft',
                category: 'Lumber',
                unit: 'Sheet',
                quantity: 145,
                minStock: 40,
                unitCost: 610.00,
                sellingPrice: 740.00,
                description: 'Standard 12mm commercial plywood sheets for formworks, partitions, and cabinetry.'
            },
            {
                id: 'PRD-1007',
                sku: 'LUM-MAR-2X3',
                name: 'Kiln-Dried Good Lumber 2" x 3" x 10ft',
                category: 'Lumber',
                unit: 'Piece',
                quantity: 210,
                minStock: 60,
                unitCost: 240.00,
                sellingPrice: 305.00,
                description: 'Treated kiln-dried framing lumber for ceiling joists, trusses, and temporary scaffolding.'
            },
            {
                id: 'PRD-1008',
                sku: 'ROF-GIS-26G',
                name: 'Corrugated GI Sheet Gauge 26 x 8ft',
                category: 'Roofing Materials',
                unit: 'Sheet',
                quantity: 32,
                minStock: 50,
                unitCost: 325.00,
                sellingPrice: 395.00,
                description: 'Galvanized iron corrugated roofing sheet with anti-rust zinc coating.'
            },
            {
                id: 'PRD-1009',
                sku: 'ROF-RIB-040',
                name: 'Pre-Painted Rib-Type Roof Sheet (0.40mm x 10ft)',
                category: 'Roofing Materials',
                unit: 'Sheet',
                quantity: 95,
                minStock: 30,
                unitCost: 540.00,
                sellingPrice: 660.00,
                description: 'Color-coated long-span rib-type roofing panel in Colonial Red finish.'
            },
            {
                id: 'PRD-1010',
                sku: 'PLM-PVC-100',
                name: 'Neltex PVC Sanitary Pipe 4" x 3m (Series 1000)',
                category: 'Plumbing Materials',
                unit: 'Length',
                quantity: 118,
                minStock: 35,
                unitCost: 390.00,
                sellingPrice: 485.00,
                description: 'Thick-wall uPVC sanitary drain, waste, and vent pipe for residential and commercial plumbing.'
            },
            {
                id: 'PRD-1011',
                sku: 'PLM-PPR-020',
                name: 'PPR Waterline Pipe 1/2" (20mm) x 4m PN20',
                category: 'Plumbing Materials',
                unit: 'Length',
                quantity: 190,
                minStock: 50,
                unitCost: 165.00,
                sellingPrice: 215.00,
                description: 'Hot and cold potable water supply PPR pipe rated PN20.'
            },
            {
                id: 'PRD-1012',
                sku: 'ELC-THH-35M',
                name: 'THHN Stranded Electrical Wire 3.5mm² (150m)',
                category: 'Electrical Supplies',
                unit: 'Roll',
                quantity: 28,
                minStock: 12,
                unitCost: 3450.00,
                sellingPrice: 4150.00,
                description: 'UL-listed copper stranded building wire for power outlets and lighting circuits.'
            },
            {
                id: 'PRD-1013',
                sku: 'PNT-LAT-04L',
                name: 'Boysen Permacoat Flat Latex White (4L)',
                category: 'Paints and Finishing',
                unit: 'Gallon',
                quantity: 86,
                minStock: 25,
                unitCost: 615.00,
                sellingPrice: 760.00,
                description: '100% acrylic water-based interior and exterior primer and flat wall finish.'
            },
            {
                id: 'PRD-1014',
                sku: 'HRD-NAI-025',
                name: 'Umbrella Roofing Nails 2-1/2" (25kg Box)',
                category: 'Hardware and Tools',
                unit: 'Box',
                quantity: 14,
                minStock: 20,
                unitCost: 1480.00,
                sellingPrice: 1790.00,
                description: 'Galvanized twisted-shank umbrella head nails with neoprene washer.'
            },
            {
                id: 'PRD-1015',
                sku: 'HRD-TIE-016',
                name: 'G.I. Tie Wire Gauge #16 (35kg Roll)',
                category: 'Hardware and Tools',
                unit: 'Roll',
                quantity: 42,
                minStock: 15,
                unitCost: 1850.00,
                sellingPrice: 2250.00,
                description: 'Soft annealed galvanized tie wire for rebar tying and formwork bundling.'
            },
            {
                id: 'PRD-1016',
                sku: 'AGG-SND-WAS',
                name: 'Washed River Sand (S1 Screened)',
                category: 'Aggregates',
                unit: 'Cu.m.',
                quantity: 54,
                minStock: 20,
                unitCost: 920.00,
                sellingPrice: 1250.00,
                description: 'Clean washed S1 sand ideal for concrete mixing, plastering, and CHB mortar.'
            },
            {
                id: 'PRD-1017',
                sku: 'AGG-CHB-004',
                name: 'Concrete Hollow Blocks 4" (CHB Standard)',
                category: 'Aggregates',
                unit: 'Piece',
                quantity: 2850,
                minStock: 800,
                unitCost: 11.50,
                sellingPrice: 15.50,
                description: 'Machine-pressed 4-inch non-load bearing concrete hollow blocks.'
            },
            {
                id: 'PRD-1018',
                sku: 'EQP-MIX-1BG',
                name: 'Portable 1-Bagger Concrete Mixer (Honda GX200)',
                category: 'Construction Equipment',
                unit: 'Set',
                quantity: 0,
                minStock: 2,
                unitCost: 24500.00,
                sellingPrice: 29800.00,
                description: 'Heavy-duty drum concrete mixer powered by 6.5HP gasoline engine.'
            },
            {
                id: 'PRD-1019',
                sku: 'OTH-TRP-068',
                name: 'Heavy Duty Blue Laminated Tarpaulin 6m x 8m',
                category: 'Other Supplies',
                unit: 'Piece',
                quantity: 38,
                minStock: 10,
                unitCost: 890.00,
                sellingPrice: 1150.00,
                description: 'Waterproof UV-treated site cover sheet with reinforced brass grommets.'
            }
        ],
        suppliers: [
            {
                id: 'SUP-001',
                name: 'Republic Cement & Building Materials Inc.',
                contactPerson: 'Engr. Roberto Mendoza',
                phone: '+63 917 552 3810',
                email: 'r.mendoza@republiccement.ph',
                address: 'Brgy. Bigte, Norzagaray, Bulacan',
                status: 'Active'
            },
            {
                id: 'SUP-002',
                name: 'Pag-Asa Steel Works Corporation',
                contactPerson: 'Marisol Villanueva',
                phone: '+63 918 640 9123',
                email: 'sales@pagasasteel.com.ph',
                address: '308 Amang Rodriguez Ave., Pasig City, Metro Manila',
                status: 'Active'
            },
            {
                id: 'SUP-003',
                name: 'Central Luzon Timber & Plywood Trading',
                contactPerson: 'Dante Pascual',
                phone: '+63 922 418 7704',
                email: 'orders@cltimber.ph',
                address: 'MacArthur Highway, Apalit, Pampanga',
                status: 'Active'
            },
            {
                id: 'SUP-004',
                name: 'Metro Manila Roofing & GI Depot',
                contactPerson: 'Clarissa Santos',
                phone: '+63 917 339 0288',
                email: 'csantos@metroroofing.ph',
                address: 'Meycauayan Industrial Park, Bulacan',
                status: 'Active'
            },
            {
                id: 'SUP-005',
                name: 'Luzon Electrical & Plumbing Supply Co.',
                contactPerson: 'Jerome Bautista',
                phone: '+63 919 881 4450',
                email: 'jbautista@luzonep.ph',
                address: 'Jose Abad Santos Ave., San Fernando, Pampanga',
                status: 'Active'
            },
            {
                id: 'SUP-006',
                name: 'Pacific Coatings & Hardware Distributors',
                contactPerson: 'Ana Liza Reyes',
                phone: '+63 917 905 6120',
                email: 'orders@pacificcoatings.ph',
                address: 'Valenzuela Gateway Complex, Valenzuela City',
                status: 'Active'
            },
            {
                id: 'SUP-007',
                name: 'Pampanga Aggregates & Quarry Enterprise',
                contactPerson: 'Nestor Dizon',
                phone: '+63 920 714 3399',
                email: 'dispatch@pampangaaggregates.ph',
                address: 'Porac-Angeles Access Rd., Porac, Pampanga',
                status: 'Inactive'
            }
        ],
        salesOrders: [
            {
                id: 'SO-2026-0114',
                orderDate: '2026-11-28',
                customerName: 'R.K. Villareal Builders Corp.',
                contactNumber: '+63 917 440 8821',
                address: 'Brgy. Telebastagan, San Fernando, Pampanga',
                items: [
                    { productId: 'PRD-1001', name: 'Portland Cement Type 1 (40kg)', unit: 'Bag', quantity: 120, unitPrice: 255.00 },
                    { productId: 'PRD-1003', name: 'Deformed Steel Bar 10mm x 6m (Grade 40)', unit: 'Length', quantity: 150, unitPrice: 185.00 },
                    { productId: 'PRD-1017', name: 'Concrete Hollow Blocks 4" (CHB Standard)', unit: 'Piece', quantity: 1000, unitPrice: 15.50 }
                ],
                discount: 1500.00,
                paymentMethod: 'Bank Transfer',
                paymentStatus: 'Paid',
                orderStatus: 'Processing',
                notes: 'Deliver to Gate 2 site foreman Engr. Marco.'
            },
            {
                id: 'SO-2026-0113',
                orderDate: '2026-11-27',
                customerName: 'Arch. Miguel Soriano',
                contactNumber: '+63 918 220 1945',
                address: 'Villa Teresa Subd., Angeles City',
                items: [
                    { productId: 'PRD-1009', name: 'Pre-Painted Rib-Type Roof Sheet (0.40mm x 10ft)', unit: 'Sheet', quantity: 40, unitPrice: 660.00 },
                    { productId: 'PRD-1014', name: 'Umbrella Roofing Nails 2-1/2" (25kg Box)', unit: 'Box', quantity: 4, unitPrice: 1790.00 }
                ],
                discount: 500.00,
                paymentMethod: 'Check',
                paymentStatus: 'Paid',
                orderStatus: 'Ready for Pickup',
                notes: 'Customer truck arriving at 2:00 PM.'
            },
            {
                id: 'SO-2026-0112',
                orderDate: '2026-11-26',
                customerName: 'Sta. Rita Commercial Hardware',
                contactNumber: '+63 922 874 5100',
                address: 'San Vicente, Sta. Rita, Pampanga',
                items: [
                    { productId: 'PRD-1010', name: 'Neltex PVC Sanitary Pipe 4" x 3m (Series 1000)', unit: 'Length', quantity: 30, unitPrice: 485.00 },
                    { productId: 'PRD-1011', name: 'PPR Waterline Pipe 1/2" (20mm) x 4m PN20', unit: 'Length', quantity: 50, unitPrice: 215.00 },
                    { productId: 'PRD-1012', name: 'THHN Stranded Electrical Wire 3.5mm² (150m)', unit: 'Roll', quantity: 6, unitPrice: 4150.00 }
                ],
                discount: 1000.00,
                paymentMethod: 'Credit Terms (30 Days)',
                paymentStatus: 'Partial',
                orderStatus: 'Delivered',
                notes: '50% downpayment settled via GCash; balance 30 days.'
            },
            {
                id: 'SO-2026-0111',
                orderDate: '2026-11-25',
                customerName: 'Engr. Patricia Lim-Tan',
                contactNumber: '+63 917 611 3342',
                address: 'Clark Freeport Zone, Mabalacat, Pampanga',
                items: [
                    { productId: 'PRD-1013', name: 'Boysen Permacoat Flat Latex White (4L)', unit: 'Gallon', quantity: 24, unitPrice: 760.00 },
                    { productId: 'PRD-1006', name: 'Ordinary Plywood 1/2" x 4ft x 8ft', unit: 'Sheet', quantity: 35, unitPrice: 740.00 }
                ],
                discount: 0,
                paymentMethod: 'Cash',
                paymentStatus: 'Paid',
                orderStatus: 'Completed',
                notes: 'Issued official sales invoice #SI-8842.'
            },
            {
                id: 'SO-2026-0110',
                orderDate: '2026-11-24',
                customerName: 'Golden Crest Homes Dev. Inc.',
                contactNumber: '+63 919 308 7721',
                address: 'Brgy. Pulung Maragul, Angeles City',
                items: [
                    { productId: 'PRD-1001', name: 'Portland Cement Type 1 (40kg)', unit: 'Bag', quantity: 200, unitPrice: 255.00 },
                    { productId: 'PRD-1016', name: 'Washed River Sand (S1 Screened)', unit: 'Cu.m.', quantity: 18, unitPrice: 1250.00 },
                    { productId: 'PRD-1015', name: 'G.I. Tie Wire Gauge #16 (35kg Roll)', unit: 'Roll', quantity: 8, unitPrice: 2250.00 }
                ],
                discount: 2000.00,
                paymentMethod: 'Bank Transfer',
                paymentStatus: 'Paid',
                orderStatus: 'Completed',
                notes: 'Delivered in 2 dump truck batches.'
            },
            {
                id: 'SO-2026-0109',
                orderDate: '2026-11-22',
                customerName: 'J. Mercado Residential Project',
                contactNumber: '+63 927 512 9044',
                address: 'Mexico, Pampanga',
                items: [
                    { productId: 'PRD-1004', name: 'Deformed Steel Bar 12mm x 6m (Grade 40)', unit: 'Length', quantity: 60, unitPrice: 265.00 },
                    { productId: 'PRD-1007', name: 'Kiln-Dried Good Lumber 2" x 3" x 10ft', unit: 'Piece', quantity: 45, unitPrice: 305.00 }
                ],
                discount: 0,
                paymentMethod: 'GCash / E-Wallet',
                paymentStatus: 'Unpaid',
                orderStatus: 'Pending',
                notes: 'Awaiting payment confirmation before dispatch.'
            },
            {
                id: 'SO-2026-0108',
                orderDate: '2026-11-20',
                customerName: 'NorthStar Builders & Contractors',
                contactNumber: '+63 917 899 1120',
                address: 'Tarlac City, Tarlac',
                items: [
                    { productId: 'PRD-1008', name: 'Corrugated GI Sheet Gauge 26 x 8ft', unit: 'Sheet', quantity: 25, unitPrice: 395.00 }
                ],
                discount: 0,
                paymentMethod: 'Cash',
                paymentStatus: 'Refunded',
                orderStatus: 'Cancelled',
                notes: 'Client switched to rib-type roofing specification.'
            },
            {
                id: 'SO-2026-0107',
                orderDate: '2026-11-18',
                customerName: 'Bacolor Municipal Annex Project',
                contactNumber: '+63 918 773 4020',
                address: 'Cabambangan, Bacolor, Pampanga',
                items: [
                    { productId: 'PRD-1002', name: 'Pozzolan Cement (40kg)', unit: 'Bag', quantity: 90, unitPrice: 242.00 },
                    { productId: 'PRD-1019', name: 'Heavy Duty Blue Laminated Tarpaulin 6m x 8m', unit: 'Piece', quantity: 10, unitPrice: 1150.00 }
                ],
                discount: 500.00,
                paymentMethod: 'Check',
                paymentStatus: 'Paid',
                orderStatus: 'Completed',
                notes: 'Signed delivery receipt received by warehouse clerk.'
            }
        ],
        purchaseRequests: [
            {
                id: 'PR-2026-0041',
                requestDate: '2026-11-28',
                expectedDate: '2026-12-03',
                supplierId: 'SUP-002',
                supplierName: 'Pag-Asa Steel Works Corporation',
                requestedBy: 'Carlo Navarro (Warehouse Lead)',
                items: [
                    { productId: 'PRD-1004', name: 'Deformed Steel Bar 12mm x 6m (Grade 40)', unit: 'Length', quantity: 200, unitCost: 218.00 },
                    { productId: 'PRD-1005', name: 'Deformed Steel Bar 16mm x 6m (Grade 60)', unit: 'Length', quantity: 120, unitCost: 395.00 }
                ],
                status: 'Pending Approval',
                notes: 'Urgent restock: 16mm bars are out of stock and 12mm bars below minimum level.'
            },
            {
                id: 'PR-2026-0040',
                requestDate: '2026-11-26',
                expectedDate: '2026-12-01',
                supplierId: 'SUP-001',
                supplierName: 'Republic Cement & Building Materials Inc.',
                requestedBy: 'Elena Macapagal (Inventory Clerk)',
                items: [
                    { productId: 'PRD-1002', name: 'Pozzolan Cement (40kg)', unit: 'Bag', quantity: 250, unitCost: 205.00 },
                    { productId: 'PRD-1001', name: 'Portland Cement Type 1 (40kg)', unit: 'Bag', quantity: 300, unitCost: 215.00 }
                ],
                status: 'Approved',
                notes: 'Approved for bulk December project allocation.'
            },
            {
                id: 'PR-2026-0039',
                requestDate: '2026-11-24',
                expectedDate: '2026-11-30',
                supplierId: 'SUP-004',
                supplierName: 'Metro Manila Roofing & GI Depot',
                requestedBy: 'Carlo Navarro (Warehouse Lead)',
                items: [
                    { productId: 'PRD-1008', name: 'Corrugated GI Sheet Gauge 26 x 8ft', unit: 'Sheet', quantity: 120, unitCost: 325.00 }
                ],
                status: 'Ordered',
                notes: 'Converted to PO-2026-0029.'
            },
            {
                id: 'PR-2026-0038',
                requestDate: '2026-11-21',
                expectedDate: '2026-11-28',
                supplierId: 'SUP-006',
                supplierName: 'Pacific Coatings & Hardware Distributors',
                requestedBy: 'Mark Anthony Reyes (Purchasing)',
                items: [
                    { productId: 'PRD-1014', name: 'Umbrella Roofing Nails 2-1/2" (25kg Box)', unit: 'Box', quantity: 30, unitCost: 1480.00 },
                    { productId: 'PRD-1013', name: 'Boysen Permacoat Flat Latex White (4L)', unit: 'Gallon', quantity: 40, unitCost: 615.00 }
                ],
                status: 'Pending Approval',
                notes: 'Replenish umbrella nails before holiday rush.'
            },
            {
                id: 'PR-2026-0037',
                requestDate: '2026-11-18',
                expectedDate: '2026-11-24',
                supplierId: 'SUP-003',
                supplierName: 'Central Luzon Timber & Plywood Trading',
                requestedBy: 'Elena Macapagal (Inventory Clerk)',
                items: [
                    { productId: 'PRD-1006', name: 'Ordinary Plywood 1/2" x 4ft x 8ft', unit: 'Sheet', quantity: 100, unitCost: 610.00 }
                ],
                status: 'Received',
                notes: 'Inspected and stocked in Bay 4.'
            },
            {
                id: 'PR-2026-0036',
                requestDate: '2026-11-15',
                expectedDate: '2026-11-22',
                supplierId: 'SUP-005',
                supplierName: 'Luzon Electrical & Plumbing Supply Co.',
                requestedBy: 'Mark Anthony Reyes (Purchasing)',
                items: [
                    { productId: 'PRD-1012', name: 'THHN Stranded Electrical Wire 3.5mm² (150m)', unit: 'Roll', quantity: 20, unitCost: 3450.00 }
                ],
                status: 'Draft',
                notes: 'Verifying copper pricing discount for 20+ rolls.'
            }
        ],
        purchaseOrders: [
            {
                id: 'PO-2026-0031',
                poDate: '2026-11-27',
                expectedDate: '2026-12-02',
                supplierId: 'SUP-001',
                supplierName: 'Republic Cement & Building Materials Inc.',
                supplierContact: 'Engr. Roberto Mendoza',
                supplierPhone: '+63 917 552 3810',
                supplierEmail: 'r.mendoza@republiccement.ph',
                supplierAddress: 'Brgy. Bigte, Norzagaray, Bulacan',
                deliveryAddress: DEFAULT_COMPANY.warehouseAddress,
                items: [
                    { productId: 'PRD-1002', name: 'Pozzolan Cement (40kg)', unit: 'Bag', quantity: 250, unitPrice: 205.00 },
                    { productId: 'PRD-1001', name: 'Portland Cement Type 1 (40kg)', unit: 'Bag', quantity: 300, unitPrice: 215.00 }
                ],
                includeTax: true,
                taxRate: 12,
                status: 'Approved',
                preparedBy: 'Mark Anthony Reyes',
                approvedBy: 'Juan Dela Cruz',
                terms: '1. Delivery must be completed on or before the expected delivery date.\n2. All bags must be dry, sealed, and free from moisture damage.\n3. Payment Terms: Net 30 Days upon complete delivery and official invoice receipt.'
            },
            {
                id: 'PO-2026-0030',
                poDate: '2026-11-25',
                expectedDate: '2026-12-01',
                supplierId: 'SUP-002',
                supplierName: 'Pag-Asa Steel Works Corporation',
                supplierContact: 'Marisol Villanueva',
                supplierPhone: '+63 918 640 9123',
                supplierEmail: 'sales@pagasasteel.com.ph',
                supplierAddress: '308 Amang Rodriguez Ave., Pasig City, Metro Manila',
                deliveryAddress: DEFAULT_COMPANY.warehouseAddress,
                items: [
                    { productId: 'PRD-1003', name: 'Deformed Steel Bar 10mm x 6m (Grade 40)', unit: 'Length', quantity: 300, unitPrice: 152.00 },
                    { productId: 'PRD-1004', name: 'Deformed Steel Bar 12mm x 6m (Grade 40)', unit: 'Length', quantity: 150, unitPrice: 218.00 }
                ],
                includeTax: true,
                taxRate: 12,
                status: 'Pending',
                preparedBy: 'Mark Anthony Reyes',
                approvedBy: 'Pending Signature',
                terms: '1. Mill certificate required upon delivery.\n2. Standard 6-meter length tolerance applies.\n3. Payment Terms: 50% DP, 50% COD.'
            },
            {
                id: 'PO-2026-0029',
                poDate: '2026-11-24',
                expectedDate: '2026-11-30',
                supplierId: 'SUP-004',
                supplierName: 'Metro Manila Roofing & GI Depot',
                supplierContact: 'Clarissa Santos',
                supplierPhone: '+63 917 339 0288',
                supplierEmail: 'csantos@metroroofing.ph',
                supplierAddress: 'Meycauayan Industrial Park, Bulacan',
                deliveryAddress: DEFAULT_COMPANY.warehouseAddress,
                items: [
                    { productId: 'PRD-1008', name: 'Corrugated GI Sheet Gauge 26 x 8ft', unit: 'Sheet', quantity: 120, unitPrice: 325.00 },
                    { productId: 'PRD-1009', name: 'Pre-Painted Rib-Type Roof Sheet (0.40mm x 10ft)', unit: 'Sheet', quantity: 50, unitPrice: 540.00 }
                ],
                includeTax: true,
                taxRate: 12,
                status: 'Sent to Supplier',
                preparedBy: 'Mark Anthony Reyes',
                approvedBy: 'Juan Dela Cruz',
                terms: '1. Sheets must have protective interleaving to avoid scratches.\n2. Notify warehouse 2 hours prior to truck arrival.'
            },
            {
                id: 'PO-2026-0028',
                poDate: '2026-11-18',
                expectedDate: '2026-11-24',
                supplierId: 'SUP-003',
                supplierName: 'Central Luzon Timber & Plywood Trading',
                supplierContact: 'Dante Pascual',
                supplierPhone: '+63 922 418 7704',
                supplierEmail: 'orders@cltimber.ph',
                supplierAddress: 'MacArthur Highway, Apalit, Pampanga',
                deliveryAddress: DEFAULT_COMPANY.warehouseAddress,
                items: [
                    { productId: 'PRD-1006', name: 'Ordinary Plywood 1/2" x 4ft x 8ft', unit: 'Sheet', quantity: 100, unitPrice: 610.00 },
                    { productId: 'PRD-1007', name: 'Kiln-Dried Good Lumber 2" x 3" x 10ft', unit: 'Piece', quantity: 120, unitPrice: 240.00 }
                ],
                includeTax: false,
                taxRate: 0,
                status: 'Delivered',
                preparedBy: 'Elena Macapagal',
                approvedBy: 'Juan Dela Cruz',
                terms: '1. Moisture content below 15% required.\n2. Delivered and inspected at Bay 4.'
            },
            {
                id: 'PO-2026-0027',
                poDate: '2026-11-14',
                expectedDate: '2026-11-20',
                supplierId: 'SUP-005',
                supplierName: 'Luzon Electrical & Plumbing Supply Co.',
                supplierContact: 'Jerome Bautista',
                supplierPhone: '+63 919 881 4450',
                supplierEmail: 'jbautista@luzonep.ph',
                supplierAddress: 'Jose Abad Santos Ave., San Fernando, Pampanga',
                deliveryAddress: DEFAULT_COMPANY.warehouseAddress,
                items: [
                    { productId: 'PRD-1010', name: 'Neltex PVC Sanitary Pipe 4" x 3m (Series 1000)', unit: 'Length', quantity: 80, unitPrice: 390.00 },
                    { productId: 'PRD-1011', name: 'PPR Waterline Pipe 1/2" (20mm) x 4m PN20', unit: 'Length', quantity: 100, unitPrice: 165.00 }
                ],
                includeTax: true,
                taxRate: 12,
                status: 'Delivered',
                preparedBy: 'Mark Anthony Reyes',
                approvedBy: 'Juan Dela Cruz',
                terms: '1. Standard manufacturer warranty applies.\n2. Net 15 Days.'
            }
        ],
        notifications: [
            {
                id: 'NTF-1',
                title: 'Out of Stock Alert',
                message: 'Deformed Steel Bar 16mm x 6m & Portable Concrete Mixer have 0 units left.',
                time: '10 mins ago',
                type: 'danger',
                read: false,
                link: '/inventory'
            },
            {
                id: 'NTF-2',
                title: 'Purchase Request Pending',
                message: 'PR-2026-0041 (Pag-Asa Steel Works) awaits manager approval.',
                time: '45 mins ago',
                type: 'warning',
                read: false,
                link: '/purchasing'
            },
            {
                id: 'NTF-3',
                title: 'Sales Order Ready for Pickup',
                message: 'SO-2026-0113 for Arch. Miguel Soriano is staged at Loading Bay 1.',
                time: '2 hours ago',
                type: 'info',
                read: false,
                link: '/sales'
            },
            {
                id: 'NTF-4',
                title: 'P.O. Approved',
                message: 'PO-2026-0031 (Republic Cement) approved and ready to dispatch.',
                time: 'Yesterday',
                type: 'success',
                read: true,
                link: '/purchase-orders'
            }
        ],
        monthlyAnalytics: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            sales: [425000, 480000, 515000, 492000, 588000, 610000, 565000, 642000, 695000, 738000, 785000, 620000],
            purchases: [290000, 310000, 345000, 305000, 398000, 412000, 360000, 425000, 455000, 490000, 512000, 395000]
        }
    };

    function clone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                const seeded = clone(SEED_DATA);
                localStorage.setItem(STORAGE_KEY, JSON.stringify(seeded));
                return seeded;
            }
            const parsed = JSON.parse(raw);
            return Object.assign(clone(SEED_DATA), parsed);
        } catch (err) {
            console.warn('Could not read localStorage, using in-memory seed data:', err);
            return clone(SEED_DATA);
        }
    }

    function saveState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (err) {
            console.warn('Could not write to localStorage:', err);
        }
    }

    function resetState() {
        const fresh = clone(SEED_DATA);
        saveState(fresh);
        return fresh;
    }

    function getStockStatus(product) {
        const qty = Number(product.quantity) || 0;
        const min = Number(product.minStock) || 0;
        if (qty <= 0) return 'Out of Stock';
        if (qty <= min) return 'Low Stock';
        return 'In Stock';
    }

    function formatCurrency(val) {
        const num = Number(val) || 0;
        return '₱' + num.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function formatNumber(val) {
        const num = Number(val) || 0;
        return num.toLocaleString('en-PH');
    }

    function formatDate(isoDate) {
        if (!isoDate) return '—';
        const parts = String(isoDate).split('-');
        if (parts.length !== 3) return isoDate;
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }

    function todayISO() {
        const d = new Date();
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function statusBadge(status) {
        const s = String(status || '').trim();
        const map = {
            'In Stock': 'badge-success',
            'Active': 'badge-success',
            'Paid': 'badge-success',
            'Completed': 'badge-success',
            'Delivered': 'badge-success',
            'Approved': 'badge-success',
            'Received': 'badge-success',

            'Low Stock': 'badge-warning',
            'Pending': 'badge-warning',
            'Pending Approval': 'badge-warning',
            'Partial': 'badge-warning',

            'Processing': 'badge-info',
            'Ready for Pickup': 'badge-purple',
            'Ordered': 'badge-info',
            'Sent to Supplier': 'badge-info',

            'Draft': 'badge-neutral',
            'Inactive': 'badge-neutral',
            'Refunded': 'badge-neutral',

            'Out of Stock': 'badge-danger',
            'Unpaid': 'badge-danger',
            'Cancelled': 'badge-danger'
        };
        const cls = map[s] || 'badge-neutral';
        return `<span class="badge ${cls}"><span class="badge-dot"></span>${escapeHtml(s)}</span>`;
    }

    function calcOrderSubtotal(items) {
        return (items || []).reduce((sum, item) => {
            const qty = Number(item.quantity) || 0;
            const price = Number(item.unitPrice !== undefined ? item.unitPrice : item.unitCost) || 0;
            return sum + qty * price;
        }, 0);
    }

    function calcSalesOrderTotal(order) {
        const sub = calcOrderSubtotal(order.items);
        const disc = Number(order.discount) || 0;
        return Math.max(0, sub - disc);
    }

    function calcPOTotal(po) {
        const sub = calcOrderSubtotal(po.items);
        const tax = po.includeTax ? sub * ((Number(po.taxRate) || 12) / 100) : 0;
        return { subtotal: sub, tax: tax, grandTotal: sub + tax };
    }

    function nextId(prefix, list, padLen = 4) {
        let maxNum = 0;
        (list || []).forEach((item) => {
            const match = String(item.id || '').match(/(\d+)$/);
            if (match) {
                const n = parseInt(match[1], 10);
                if (n > maxNum) maxNum = n;
            }
        });
        return `${prefix}${String(maxNum + 1).padStart(padLen, '0')}`;
    }

    function sortItems(items, key, direction) {
        const dir = direction === 'desc' ? -1 : 1;
        return items.slice().sort((a, b) => {
            let va = typeof key === 'function' ? key(a) : a[key];
            let vb = typeof key === 'function' ? key(b) : b[key];
            if (typeof va === 'number' && typeof vb === 'number') {
                return (va - vb) * dir;
            }
            va = String(va ?? '').toLowerCase();
            vb = String(vb ?? '').toLowerCase();
            return va.localeCompare(vb, undefined, { numeric: true }) * dir;
        });
    }

    function paginate(items, page, pageSize) {
        const total = items.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        const safePage = Math.min(Math.max(1, page), totalPages);
        const start = (safePage - 1) * pageSize;
        const end = Math.min(start + pageSize, total);
        return {
            items: items.slice(start, end),
            total,
            page: safePage,
            pageSize,
            totalPages,
            start: total === 0 ? 0 : start + 1,
            end
        };
    }

    function renderPagination(container, meta, onPageChange) {
        if (!container) return;
        if (meta.total === 0) {
            container.innerHTML = '';
            return;
        }
        let buttons = '';
        buttons += `<button type="button" data-page="${meta.page - 1}" ${meta.page <= 1 ? 'disabled' : ''} class="px-2.5 py-1.5 text-xs font-medium rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed">Prev</button>`;

        for (let p = 1; p <= meta.totalPages; p++) {
            if (meta.totalPages > 7 && p > 2 && p < meta.totalPages - 1 && Math.abs(p - meta.page) > 1) {
                if (p === 3 || p === meta.totalPages - 2) {
                    buttons += `<span class="px-1.5 text-xs text-slate-400">...</span>`;
                }
                continue;
            }
            const active = p === meta.page
                ? 'bg-[#172B4D] text-white border-[#172B4D]'
                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
            buttons += `<button type="button" data-page="${p}" class="px-2.5 py-1.5 text-xs font-medium rounded-lg border ${active}">${p}</button>`;
        }

        buttons += `<button type="button" data-page="${meta.page + 1}" ${meta.page >= meta.totalPages ? 'disabled' : ''} class="px-2.5 py-1.5 text-xs font-medium rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed">Next</button>`;

        container.innerHTML = `
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 py-3 border-t border-slate-200 bg-slate-50/60">
                <p class="text-xs text-slate-500">Showing <span class="font-semibold text-slate-700">${meta.start}</span> to <span class="font-semibold text-slate-700">${meta.end}</span> of <span class="font-semibold text-slate-700">${meta.total}</span> records</p>
                <div class="flex items-center gap-1.5">${buttons}</div>
            </div>
        `;
        container.querySelectorAll('button[data-page]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = parseInt(btn.getAttribute('data-page'), 10);
                if (!btn.disabled && target >= 1 && target <= meta.totalPages) {
                    onPageChange(target);
                }
            });
        });
    }

    function toast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const styles = {
            success: 'bg-emerald-600 text-white border-emerald-700',
            error: 'bg-red-600 text-white border-red-700',
            warning: 'bg-amber-500 text-slate-950 border-amber-600',
            info: 'bg-[#172B4D] text-white border-slate-800'
        };
        const icons = {
            success: 'check-circle-2',
            error: 'alert-circle',
            warning: 'alert-triangle',
            info: 'info'
        };

        const el = document.createElement('div');
        el.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium transition-all duration-200 translate-y-1 opacity-0 max-w-sm ${styles[type] || styles.info}`;
        el.innerHTML = `
            <i data-lucide="${icons[type] || 'info'}" class="w-4 h-4 shrink-0"></i>
            <span class="flex-1">${escapeHtml(message)}</span>
            <button type="button" class="opacity-75 hover:opacity-100 ml-1" aria-label="Close">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        `;
        container.appendChild(el);
        if (window.lucide) window.lucide.createIcons({ attrs: {}, nameAttr: 'data-lucide' });

        requestAnimationFrame(() => {
            el.classList.remove('translate-y-1', 'opacity-0');
        });

        const remove = () => {
            el.classList.add('opacity-0', 'translate-y-1');
            setTimeout(() => el.remove(), 200);
        };
        el.querySelector('button').addEventListener('click', remove);
        setTimeout(remove, 3600);
    }

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        const anyOpen = document.querySelectorAll('[data-modal]:not(.hidden)').length > 0;
        if (!anyOpen) {
            document.body.classList.remove('overflow-hidden');
        }
    }

    function printHtml(html) {
        const area = document.getElementById('print-area');
        if (!area) {
            window.print();
            return;
        }
        area.innerHTML = html;
        document.body.classList.add('printing-modal');
        setTimeout(() => {
            window.print();
            setTimeout(() => {
                document.body.classList.remove('printing-modal');
                area.innerHTML = '';
            }, 300);
        }, 100);
    }

    function downloadPdfFromElement(elementOrHtml, filename) {
        if (typeof window.html2pdf === 'function') {
            const wrapper = document.createElement('div');
            if (typeof elementOrHtml === 'string') {
                wrapper.innerHTML = elementOrHtml;
            } else {
                wrapper.appendChild(elementOrHtml.cloneNode(true));
            }
            wrapper.style.padding = '16px';
            wrapper.style.background = '#ffffff';
            window.html2pdf().set({
                margin: 10,
                filename: filename || 'document.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            }).from(wrapper).save();
            toast(`Downloading ${filename || 'document.pdf'}...`, 'success');
        } else {
            toast('PDF library unavailable offline. Opening print dialog (Save as PDF).', 'info');
            if (typeof elementOrHtml === 'string') {
                printHtml(elementOrHtml);
            } else {
                printHtml(elementOrHtml.outerHTML);
            }
        }
    }

    function refreshIcons() {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    window.CSStore = {
        PRODUCT_CATEGORIES,
        UNITS_OF_MEASUREMENT,
        DEFAULT_COMPANY,
        loadState,
        saveState,
        resetState,
        getStockStatus,
        formatCurrency,
        formatNumber,
        formatDate,
        todayISO,
        escapeHtml,
        statusBadge,
        calcOrderSubtotal,
        calcSalesOrderTotal,
        calcPOTotal,
        nextId,
        sortItems,
        paginate,
        renderPagination,
        toast,
        openModal,
        closeModal,
        printHtml,
        downloadPdfFromElement,
        refreshIcons
    };
})(window);
