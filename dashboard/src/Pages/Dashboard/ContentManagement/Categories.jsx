import { useContext, useEffect, useState } from "react";
import { User } from "../../../Context/UserContext";
import axios from "axios";
import profileImg from '../../../Assets/download.jpg';
import { fetchCategories } from '../Trips/TripMethods';
import './categories.css'

export default function Categories() {

  const [categories, setCategories] = useState([]);
  const [runUseEffect, setRun] = useState(0);

  const [categoryName, setCategoryName] = useState([]);
  const [imageFile, setImageFile] = useState(null);
  
  const [editingCategoryId, setEditingCategoryId] = useState(null);
  const [newCategoryName, setNewCategoryName] = useState('');
  const [newImageFile, setNewImageFile] = useState(null);

  const [addCategoryPressed, setAddCategoryPressed] = useState(false);

  const context = useContext(User);
  const token = context.auth.token;

  useEffect(() => {
    fetchCategories(token)
    .then((res) => setCategories(res))
  }, [runUseEffect]);

  function deleteCategory (category_id) {
    // console.log(category_id)
    axios.post(`http://localhost:8000/api/category/delete/${category_id}`, null, {
      headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
      }
    })
    .then(res => {
      console.log('category deleted');
      setRun(prev => prev + 1);
    })
    .catch(err => console.log(err));
  }

  function editCategory(category_id) {
    const formData = new FormData();
    formData.append("category_name", newCategoryName);
    if (newImageFile) {
      formData.append("image_path", newImageFile);
    }

    axios.post(`http://localhost:8000/api/category/edit/${category_id}`, formData, {
      headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
        "Content-Type": "multipart/form-data"
      }
    })
    .then(res => {
      console.log('category updated');
      setEditingCategoryId(null);
      setRun(prev => prev + 1);
    })
    .catch(err => console.log(err));
  }

  
  const renderCategories = categories?.map((category) => (
    <div key={category.id}>
      <div className="categories-row-card">
        <div className="categories-profile">
          <img
            src={category.image_path 
              ? `http://127.0.0.1:8000/storage/${category.image_path}`  
              : profileImg}
            alt={category.category_name}
          />
          <div className="categories-info">
            <div className="categories-title">{category.category_name}</div>
          </div>
        </div>

        <div className="categories-location">{category.trips_count}</div>
        
        <div className="categories-action">
          <button
            className="categories-edit-button"
            onClick={() => {
              setEditingCategoryId(category.id);
              setNewCategoryName(category.category_name); // prefill
              setNewImageFile(null);
            }}
          >
            Edit
          </button>
          <button
            className="categories-delete-button"
            onClick={() => deleteCategory(category.id)}
          >
            Delete
          </button>
        </div>
      </div>

      {editingCategoryId === category.id && (
        <div className="edit-inline-header">
          <input
            type="text"
            value={categoryName}
            onChange={(e) => setCategoryName(e.target.value)}
            placeholder="Category Name"
          />

          <div className="edit-image-upload">
            <label htmlFor="image-upload" className="upload-label">Choose Image</label>
            <input
              type="file"
              id="image-upload"
              accept="image/*"
              onChange={(e) => setImageFile(e.target.files[0])}
            />
            {imageFile && <span className="file-name-preview">{imageFile.name}</span>}
          </div>
          <div className="edit-buttons">
            <button className="save-btn"  onClick={() => editCategory(category.id)}>Save</button>
            <button className="cancel-btn"  onClick={() => setEditingCategoryId(null)}>Cancel</button>
          </div>
        </div>
      )}
    </div>
  ));

  function addCategory () {
    setAddCategoryPressed(true);
    const formData = new FormData();
    formData.append("category_name", categoryName);
    if (imageFile) {
      formData.append("image_path", imageFile);
    }

    axios.post(`http://localhost:8000/api/category/add`, formData, {
      headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
        "Content-Type": "multipart/form-data"
      }
    })
    .then(res => {
      console.log('category added');
      setCategoryName('');
      setImageFile(null);
      setAddCategoryPressed(false);
      setRun(prev => prev + 1);
    })
    .catch(err => console.log(err));
  }


  return (
    <div className="categories-container">
      <div className="categories-list-header">
        <div>Category</div>
        <div># Trips</div>
        <div>Action</div>
      </div>
      {renderCategories}

      {addCategoryPressed && (
        <div className="edit-inline-header">
          <input
            type="text"
            value={categoryName}
            onChange={(e) => setCategoryName(e.target.value)}
            placeholder="Category Name"
          />

          <div className="edit-image-upload">
            <label htmlFor="image-upload" className="upload-label">Choose Image</label>
            <input
              type="file"
              id="image-upload"
              accept="image/*"
              onChange={(e) => setImageFile(e.target.files[0])}
            />
            {imageFile && <span className="file-name-preview">{imageFile.name}</span>}
          </div>
          <div className="edit-buttons">
            <button className="save-btn"  onClick={addCategory}>Save</button>
            <button className="cancel-btn"  onClick={() => setAddCategoryPressed(null)}>Cancel</button>
          </div>
        </div>
      )}

      <button className="upload-label" onClick={() => setAddCategoryPressed(true)}>
        Add Category
      </button>
    </div>
  );
}
