import React, { useEffect, useState } from 'react';
import axios from 'axios';

export default function ProductPage() {
    const [categories, setCategories] = useState([]);
    const [products, setProducts] = useState([]);

    useEffect(() => {
        axios.get('/api/data').then(res => {
            setCategories(res.data.categories);
            setProducts(res.data.products);
        });
    }, []);

    return (
        <div>
            <h1>Daftar Produk</h1>
            <h2>Kategori</h2>
            <ul>
                {categories.map(cat => (
                    <li key={cat.id}>{cat.name}</li>
                ))}
            </ul>

            <h2>Produk</h2>
            <div style={{ display: 'flex', flexWrap: 'wrap' }}>
                {products.map(prod => (
                    <div key={prod.id} style={{ border: '1px solid #ccc', margin: '10px', padding: '10px' }}>
                        <img src={`/images/${prod.image}`} alt={prod.name} width="150" />
                        <h3>{prod.name}</h3>
                        <p>Kategori: {prod.category.name}</p>
                        <p>Harga: Rp {prod.price.toLocaleString()}</p>
                    </div>
                ))}
            </div>
        </div>
    );
}
