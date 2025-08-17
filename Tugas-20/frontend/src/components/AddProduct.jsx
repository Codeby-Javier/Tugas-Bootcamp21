import { useState } from 'react';
import axios from 'axios';

function AddProduct() {
  const [form, setForm] = useState({ name: '', price: '', image: null, category_id: '' });

  const handleSubmit = async (e) => {
    e.preventDefault();
    const data = new FormData();
    Object.entries(form).forEach(([key, value]) => data.append(key, value));

    await axios.post('http://localhost:8000/product/store', data);
  };

  return (
    <form onSubmit={handleSubmit}>
      <input type="text" placeholder="Nama Produk" onChange={e => setForm({...form, name: e.target.value})} />
      <input type="number" placeholder="Harga" onChange={e => setForm({...form, price: e.target.value})} />
      <input type="file" onChange={e => setForm({...form, image: e.target.files[0]})} />
      <select onChange={e => setForm({...form, category_id: e.target.value})}>
        {/* Populate with categories */}
      </select>
      <button type="submit">Tambah Produk</button>
    </form>
  );
}

export default AddProduct;
