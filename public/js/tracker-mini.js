// Ultra-simple tracker - just copy this
class MiniTracker {
    static init() {
        // 1. Update user is online
        this.ping();
        setInterval(() => this.ping(), 30000);
        
        // 2. Show online counter
        this.showCounter();
        
        // 3. Track product if URL has /product/
        if (window.location.pathname.includes('/product/')) {
            const id = window.location.pathname.match(/\/product\/(\d+)/);
            if (id) this.trackProduct(id[1]);
        }
    }
    
    static ping() {
        fetch('/api/track/ping', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content}
        });
    }
    
    static async showCounter() {
        const res = await fetch('/api/track/online-count');
        const data = await res.json();
        
        // Create or update counter
        let counter = document.getElementById('live-counter');
        if (!counter) {
            counter = document.createElement('div');
            counter.id = 'live-counter';
            counter.style.cssText = 'position:fixed;bottom:15px;right:15px;background:#10B981;color:white;padding:8px 12px;border-radius:15px;font-size:13px;z-index:10000;box-shadow:0 2px 8px rgba(0,0,0,0.2)';
            document.body.appendChild(counter);
        }
        counter.innerHTML = `👥 ${data.count || 0} Online`;
    }
    
    static trackProduct(productId) {
        fetch(`/api/track/product/${productId}`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content}
        });
    }
}

// Start when page loads
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => MiniTracker.init());
} else {
    MiniTracker.init();
}