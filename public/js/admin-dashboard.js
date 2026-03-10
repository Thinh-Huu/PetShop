/**
 * Admin Dashboard API Handler
 * Load dashboard data from API endpoints
 */

const DashboardAPI = {
    baseURL: '/api/v1/admin/dashboard',
    charts: {},
    
    /**
     * Initialize charts
     */
    initCharts() {
        // Revenue & Expenses Chart
        const revenueExpenseCtx = document.getElementById('revenueExpenseChart');
        if (revenueExpenseCtx) {
            this.charts.revenueChart = new Chart(revenueExpenseCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Doanh Thu',
                        data: [],
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 1
                    }, {
                        label: 'Chi Phí',
                        data: [],
                        backgroundColor: 'rgba(240, 147, 251, 0.8)',
                        borderColor: 'rgba(240, 147, 251, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Daily Revenue Chart
        const revenueByDayCtx = document.getElementById('revenueByDayChart');
        if (revenueByDayCtx) {
            this.charts.dailyRevenueChart = new Chart(revenueByDayCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Doanh Thu',
                        data: [],
                        backgroundColor: 'rgba(79, 172, 254, 0.2)',
                        borderColor: 'rgba(79, 172, 254, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Top Products Chart
        const topProductsCtx = document.getElementById('topProductsChart');
        if (topProductsCtx) {
            this.charts.topProductsChart = new Chart(topProductsCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Số lượng bán',
                        data: [],
                        backgroundColor: 'rgba(255, 193, 7, 0.8)',
                        borderColor: 'rgba(255, 193, 7, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } }
                }
            });
        }
        
        // New Customers Chart (12 months)
        const newCustomersCtx = document.getElementById('newCustomersChart');
        if (newCustomersCtx) {
            this.charts.newCustomersChart = new Chart(newCustomersCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Khách Hàng Mới',
                        data: [],
                        backgroundColor: 'rgba(72, 187, 120, 0.2)',
                        borderColor: 'rgba(72, 187, 120, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        
        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart');
        if (orderStatusCtx) {
            this.charts.orderStatusChart = new Chart(orderStatusCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: [],
                    datasets: [{
                        data: [],
                        backgroundColor: [
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(153, 102, 255, 0.8)'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
        
        // Expense Type Chart
        const expenseTypeCtx = document.getElementById('expenseTypeChart');
        if (expenseTypeCtx) {
            this.charts.expenseTypeChart = new Chart(expenseTypeCtx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: [],
                    datasets: [{
                        data: [],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                            'rgba(255, 159, 64, 0.8)'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    },
    
    /**
     * Load all dashboard data
     */
    async loadAll() {
        this.initCharts();
        await Promise.all([
            this.loadStats(),
            this.loadRevenueChart(),
            this.loadDailyRevenue(),
            this.loadTopProducts(),
            this.loadOrdersByStatus(),
            this.loadExpensesByType(),
            this.loadRecentOrders(),
            this.loadNewCustomers()
        ]);
    },

    /**
     * Load new customers (12 months)
     */
    async loadNewCustomers() {
        try {
            const response = await fetch(`${this.baseURL}/new-customers`);
            const result = await response.json();

            if (result.success && this.charts.newCustomersChart) {
                this.renderNewCustomersChart(result.data);
            }
        } catch (error) {
            console.error('Error loading new customers:', error);
        }
    },

    renderNewCustomersChart(data) {
        if (!this.charts.newCustomersChart) return;
        this.charts.newCustomersChart.data.labels = data.labels;
        this.charts.newCustomersChart.data.datasets[0].data = data.data;
        this.charts.newCustomersChart.update();
    },

    /**
     * Load statistics cards
     */
    async loadStats() {
        try {
            const response = await fetch(`${this.baseURL}/stats`);
            const result = await response.json();
            
            if (result.success) {
                this.updateStatsCards(result.data);
            }
        } catch (error) {
            console.error('Error loading stats:', error);
        }
    },

    /**
     * Load revenue chart (monthly)
     */
    async loadRevenueChart() {
        try {
            const response = await fetch(`${this.baseURL}/revenue-chart`);
            const result = await response.json();
            
            if (result.success && this.charts.revenueChart) {
                this.renderRevenueChart(result.data);
            }
        } catch (error) {
            console.error('Error loading revenue chart:', error);
        }
    },

    /**
     * Load daily revenue (7 days)
     */
    async loadDailyRevenue() {
        try {
            const response = await fetch(`${this.baseURL}/daily-revenue`);
            const result = await response.json();
            
            if (result.success && this.charts.dailyRevenueChart) {
                this.renderDailyRevenueChart(result.data);
            }
        } catch (error) {
            console.error('Error loading daily revenue:', error);
        }
    },

    /**
     * Load top selling products
     */
    async loadTopProducts() {
        try {
            const response = await fetch(`${this.baseURL}/top-products`);
            const result = await response.json();
            
            if (result.success && this.charts.topProductsChart) {
                this.renderTopProductsChart(result.data);
            }
        } catch (error) {
            console.error('Error loading top products:', error);
        }
    },

    /**
     * Load orders by status
     */
    async loadOrdersByStatus() {
        try {
            const response = await fetch(`${this.baseURL}/orders-by-status`);
            const result = await response.json();
            
            if (result.success && this.charts.orderStatusChart) {
                this.renderOrderStatusChart(result.data);
            }
        } catch (error) {
            console.error('Error loading orders by status:', error);
        }
    },
    
    /**
     * Load expenses by type
     */
    async loadExpensesByType() {
        try {
            const response = await fetch(`${this.baseURL}/expenses-by-type`);
            const result = await response.json();
            
            if (result.success && this.charts.expenseTypeChart) {
                this.renderExpenseTypeChart(result.data);
            }
        } catch (error) {
            console.error('Error loading expenses by type:', error);
        }
    },

    /**
     * Load recent orders table
     */
    async loadRecentOrders() {
        try {
            const response = await fetch(`${this.baseURL}/recent-orders`);
            const result = await response.json();
            
            if (result.success) {
                this.renderRecentOrders(result.data);
            }
        } catch (error) {
            console.error('Error loading recent orders:', error);
        }
    },

    /**
     * Update statistics cards
     */
    updateStatsCards(stats) {
        // Update revenue
        const revenueEl = document.getElementById('total-revenue');
        if (revenueEl) revenueEl.textContent = this.formatCurrency(stats.revenue);

        // Update expenses
        const expensesEl = document.getElementById('total-expenses');
        if (expensesEl) expensesEl.textContent = this.formatCurrency(stats.expenses);

        // Update profit
        const profitEl = document.getElementById('total-profit');
        if (profitEl) profitEl.textContent = this.formatCurrency(stats.profit);

        // Update orders
        const ordersEl = document.getElementById('total-orders');
        if (ordersEl) ordersEl.textContent = this.formatNumber(stats.orders);

        // Update customers
        const customersEl = document.getElementById('total-customers');
        if (customersEl) customersEl.textContent = this.formatNumber(stats.customers);

        // Update pets
        const petsEl = document.getElementById('total-pets');
        if (petsEl) petsEl.textContent = this.formatNumber(stats.pets);

        // Update products
        const productsEl = document.getElementById('total-products');
        if (productsEl) productsEl.textContent = this.formatNumber(stats.products);
        
        // Update profit margin
        const profitMargin = stats.revenue > 0 ? ((stats.profit / stats.revenue) * 100).toFixed(1) : 0;
        const profitMarginEl = document.getElementById('profit-margin');
        if (profitMarginEl) profitMarginEl.textContent = profitMargin + '%';
    },

    /**
     * Render revenue chart
     */
    renderRevenueChart(data) {
        if (!this.charts.revenueChart) return;

        this.charts.revenueChart.data.labels = data.labels;
        this.charts.revenueChart.data.datasets[0].data = data.revenue;
        this.charts.revenueChart.data.datasets[1].data = data.expenses;
        this.charts.revenueChart.update();
    },

    /**
     * Render daily revenue chart
     */
    renderDailyRevenueChart(data) {
        if (!this.charts.dailyRevenueChart) return;

        this.charts.dailyRevenueChart.data.labels = data.labels;
        this.charts.dailyRevenueChart.data.datasets[0].data = data.revenue;
        this.charts.dailyRevenueChart.update();
    },

    /**
     * Render top products chart
     */
    renderTopProductsChart(data) {
        if (!this.charts.topProductsChart) return;

        const labels = data.map(item => item.TenSP);
        const values = data.map(item => item.total_sold);

        this.charts.topProductsChart.data.labels = labels;
        this.charts.topProductsChart.data.datasets[0].data = values;
        this.charts.topProductsChart.update();
    },

    /**
     * Render order status chart
     */
    renderOrderStatusChart(data) {
        if (!this.charts.orderStatusChart) return;

        const labels = data.map(item => item.TrangThaiDH);
        const values = data.map(item => item.count);

        this.charts.orderStatusChart.data.labels = labels;
        this.charts.orderStatusChart.data.datasets[0].data = values;
        this.charts.orderStatusChart.update();
    },
    
    /**
     * Render expense type chart
     */
    renderExpenseTypeChart(data) {
        if (!this.charts.expenseTypeChart) return;

        const labels = data.map(item => item.LoaiChiPhi);
        const values = data.map(item => item.total);

        this.charts.expenseTypeChart.data.labels = labels;
        this.charts.expenseTypeChart.data.datasets[0].data = values;
        this.charts.expenseTypeChart.update();
    },

    /**
     * Render recent orders table
     */
    renderRecentOrders(orders) {
        const tbody = document.getElementById('recent-orders-tbody');
        if (!tbody) return;

        if (orders.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Không có đơn hàng nào</td></tr>';
            return;
        }

        tbody.innerHTML = orders.map(order => {
            const statusLabels = {
                1: '<span class="badge bg-warning">Chờ xử lý</span>',
                2: '<span class="badge bg-info">Đang xử lý</span>',
                3: '<span class="badge bg-success">Hoàn thành</span>',
                4: '<span class="badge bg-danger">Đã hủy</span>'
            };

            const customerName = order.khachhang?.HoTen || 'N/A';
            const status = statusLabels[order.TrangThaiDonHang] || '<span class="badge bg-secondary">N/A</span>';
            const total = this.formatCurrency(order.TongTien);

            return `
                <tr>
                    <td>#${order.DonHangID}</td>
                    <td>${customerName}</td>
                    <td>${total}</td>
                    <td>${status}</td>
                    <td>
                        <a href="/admin/orders/${order.DonHangID}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    },

    /**
     * Format currency
     */
    formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + ' VNĐ';
    },

    /**
     * Format number
     */
    formatNumber(num) {
        return new Intl.NumberFormat('vi-VN').format(num);
    }
};

// Auto-load on page ready
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on dashboard page
    if (document.getElementById('total-revenue')) {
        DashboardAPI.loadAll();
    }
});
