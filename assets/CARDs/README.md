# MTC Cards View - Soft Modern Design

Koleksi contoh card designs dengan warna soft dan modern untuk sistem Maintenance Tracking & Control (MTC).

## 🎨 Soft Modern Color Palette

### **Primary Colors**
- **Primary Soft**: #6366f1 (Indigo Soft)
- **Primary Light**: #818cf8 (Indigo Light)
- **Primary Pale**: #e0e7ff (Indigo Pale)

### **Secondary Colors**
- **Secondary Soft**: #14b8a6 (Teal Soft)
- **Secondary Light**: #2dd4bf (Teal Light)
- **Secondary Pale**: #ccfbf1 (Teal Pale)

### **Accent Colors**
- **Accent Soft**: #f59e0b (Amber Soft)
- **Accent Light**: #fbbf24 (Amber Light)
- **Accent Pale**: #fef3c7 (Amber Pale)

### **Status Colors**
- **Success Soft**: #10b981 (Emerald Soft)
- **Warning Soft**: #f97316 (Orange Soft)
- **Danger Soft**: #ef4444 (Red Soft)
- **Info Soft**: #3b82f6 (Blue Soft)

### **Neutral Colors**
- **Neutral 50**: #f9fafb (Almost White)
- **Neutral 100**: #f3f4f6 (Light Gray)
- **Neutral 200**: #e5e7eb (Medium Light Gray)
- **Neutral 300**: #d1d5db (Medium Gray)
- **Neutral 400**: #9ca3af (Gray)
- **Neutral 500**: #6b7280 (Medium Dark Gray)
- **Neutral 600**: #4b5563 (Dark Gray)
- **Neutral 700**: #374151 (Very Dark Gray)
- **Neutral 800**: #1f2937 (Almost Black)
- **Neutral 900**: #111827 (Black)

## 📋 Daftar Card Types dengan Soft Modern Design

### 1. **Basic Metric Cards**
- Menampilkan metrik utama dengan gradient text effect
- Soft background dengan backdrop blur
- Hover effect dengan top border gradient
- Metric change indicators dengan soft background colors

### 2. **Icon Cards**
- Icon besar dengan soft gradient background
- Hover effect dengan scale dan rotate animation
- Rounded corners (25px) untuk modern look
- Soft shadows untuk depth

### 3. **Progress Cards**
- Progress bars dengan gradient fills
- Soft background untuk progress container
- Modern rounded corners (10px)
- Smooth transitions untuk progress animations

### 4. **Stats Grid Cards**
- Grid layout dengan soft backgrounds
- Hover effects dengan subtle transform
- Modern border radius (15px)
- Gradient text values untuk visual appeal

### 5. **Activity Cards**
- Soft rounded icon containers (15px)
- Hover effects dengan background highlight
- Modern spacing dan typography
- Subtle borders untuk separation

### 6. **Team Performance Cards**
- Modern avatar dengan rounded corners (20px)
- Soft shadows untuk avatar frames
- Gradient performance scores
- Hover effects untuk entire team member rows

### 7. **Alert & Status Cards**
- Soft background dengan left border accents
- Modern typography dengan proper hierarchy
- Subtle shadows untuk depth
- Color-coded icons dengan soft tones

### 8. **Chart Cards**
- Soft background containers untuk charts
- Modern rounded corners (15px)
- Gradient fills untuk chart elements
- Hover effects untuk interactive chart bars

## 🎨 Fitur Soft Modern Design

### **Visual Effects**
- **Backdrop Blur**: `backdrop-filter: blur(20px)` untuk glass morphism effect
- **Soft Shadows**: Multi-layer shadows dengan subtle opacity
- **Gradient Text**: CSS gradient clipping untuk modern text effects
- **Smooth Transitions**: Cubic bezier transitions untuk natural movement

### **Typography**
- **Font Family**: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif
- **Font Weights**: 400, 500, 600, 700 untuk proper hierarchy
- **Text Gradients**: Modern gradient effects untuk headings dan values
- **Letter Spacing**: 1.5px untuk labels untuk better readability

### **Layout & Spacing**
- **Border Radius**: 20px untuk cards, 15px untuk containers, 25px untuk icons
- **Padding**: Generous spacing (25-30px) untuk breathability
- **Gap Systems**: Consistent gap usage (12px, 20px) throughout
- **Grid Systems**: Modern CSS Grid untuk responsive layouts

### **Color Application**
- **Background Gradients**: Subtle gradients untuk page backgrounds
- **Glass Morphism**: Semi-transparent backgrounds dengan backdrop blur
- **Pale Accents**: Soft pale colors untuk backgrounds dan highlights
- **Gradient Borders**: Top border gradients untuk hover states

## 🚀 Implementasi Soft Modern

### **Basic Card Structure**
```html
<div class="card modern-card">
    <div class="card-header card-header-modern">
        <h5><i class="fas fa-tools"></i>Total Work Order</h5>
    </div>
    <div class="card-body card-body-modern text-center">
        <div class="metric-value-modern">156</div>
        <div class="metric-label-modern">Work Orders</div>
        <div class="metric-change-modern positive">
            <i class="fas fa-arrow-up"></i>12% dari bulan lalu
        </div>
    </div>
</div>
```

### **Icon Card Implementation**
```html
<div class="card modern-card icon-card-modern primary">
    <div class="card-body card-body-modern">
        <div class="card-icon-modern">
            <i class="fas fa-cogs"></i>
        </div>
        <h5>Machine Performance</h5>
        <div class="metric-value-modern">94.2</div>
        <div class="metric-label-modern">Efficiency %</div>
    </div>
</div>
```

### **Progress Card Implementation**
```html
<div class="card modern-card progress-card-modern">
    <div class="card-header card-header-modern">
        <h5><i class="fas fa-tasks"></i>Monthly Target</h5>
    </div>
    <div class="card-body card-body-modern">
        <div class="progress-label-modern">
            <span>Work Orders Completed</span>
            <span>75%</span>
        </div>
        <div class="progress">
            <div class="progress-bar" style="width: 75%"></div>
        </div>
        <div class="text-center mt-4">
            <div class="metric-value-modern">117 / 156</div>
            <div class="metric-label-modern">WO Completed</div>
        </div>
    </div>
</div>
```

## 📱 Responsive Design

### **Desktop (≥992px)**
- 4 columns untuk basic cards
- 2 columns untuk stats grid
- Full width untuk team cards
- Large padding dan spacing

### **Tablet (≥768px)**
- 2 columns untuk basic cards
- 1 column untuk stats grid
- Full width untuk team cards
- Medium padding dan spacing

### **Mobile (<768px)**
- 1 column untuk semua cards
- Stacked layout
- Reduced font sizes (2.2rem untuk metric values)
- Compact padding dan spacing

## 🔧 CSS Variables System

```css
:root {
    /* Soft Modern Color Palette */
    --primary-soft: #6366f1;
    --primary-light: #818cf8;
    --primary-pale: #e0e7ff;
    
    --secondary-soft: #14b8a6;
    --secondary-light: #2dd4bf;
    --secondary-pale: #ccfbf1;
    
    /* Shadow System */
    --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --shadow-large: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    
    /* Neutral Colors */
    --neutral-50: #f9fafb;
    --neutral-100: #f3f4f6;
    --neutral-200: #e5e7eb;
    /* ... */
}
```

## 🎯 Animations & Interactions

### **Card Animations**
```css
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modern-card {
    animation: fadeInUp 0.6s ease forwards;
}
```

### **Hover Effects**
- **Transform**: `translateY(-8px)` untuk lift effect
- **Shadow**: Enhanced shadow pada hover
- **Border**: Gradient top border appears on hover
- **Icon**: Scale dan rotate untuk icon cards

### **Progress Animations**
- **Smooth Transitions**: 1s ease untuk progress bars
- **Gradient Fills**: Modern gradient untuk progress bars
- **Rounded Corners**: 10px border radius untuk modern look

## 📁 Struktur File

```
MTC/CARDs/
├── index.php          # Halaman utama dengan soft modern design
├── README.md          # Dokumentasi soft modern design
└── assets/           # Folder assets (CSS, JS, Images)
```

## 🔧 Dependencies

### **CSS Frameworks**
- Bootstrap 5.3.0 untuk grid system
- Font Awesome 6.4.0 untuk icons
- Custom CSS untuk soft modern styling

### **JavaScript**
- Bootstrap Bundle JS

### **CDN Links**
```html
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

## 🎨 Design Principles

### **Softness**
- Pale color palette untuk gentle appearance
- Rounded corners untuk friendly look
- Soft shadows untuk subtle depth
- Smooth transitions untuk natural movement

### **Modernity**
- Glass morphism effects dengan backdrop blur
- Gradient text dan backgrounds
- Clean typography dengan proper hierarchy
- Minimal design dengan maximum impact

### **Accessibility**
- High contrast ratios untuk readability
- Semantic HTML structure
- Proper ARIA labels
- Keyboard navigation support

### **Performance**
- Optimized CSS dengan variables
- Efficient animations
- Minimal JavaScript
- Fast loading times

## 🔍 Demo

Buka `index.php` di browser untuk melihat semua contoh soft modern cards:

- Basic Metric Cards dengan gradient text
- Icon Cards dengan hover animations
- Progress Cards dengan smooth transitions
- Stats Grid Cards dengan modern layout
- Activity Cards dengan soft interactions
- Team Performance Cards dengan modern avatars
- Alert & Status Cards dengan soft colors
- Chart Cards dengan modern visualizations

## 📝 Implementation Notes

### **Color Usage**
- Gunakan CSS variables untuk consistent theming
- Pale colors untuk backgrounds
- Soft colors untuk accents
- Gradient effects untuk visual interest

### **Typography**
- 'Inter' font untuk modern appearance
- Proper font weight hierarchy
- Gradient text untuk headings
- Adequate letter spacing untuk readability

### **Spacing**
- Generous padding untuk breathability
- Consistent gap systems
- Modern border radius
- Proper visual hierarchy

### **Interactions**
- Smooth hover transitions
- Subtle animations
- Visual feedback untuk user actions
- Accessible interaction patterns

---

**Created for MTC Analysis System with Soft Modern Design**  
*Last Updated: September 2025*
