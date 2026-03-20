import React, { useState } from 'react';

const ActivityModal = ({ activity, isOpen, onClose }) => {
  const [selectedImage, setSelectedImage] = useState(null);
  const [isLightboxOpen, setIsLightboxOpen] = useState(false);

  if (!isOpen || !activity) return null;

  const allImages = {
    'Agriculture': [
      '/images/plantation1.jpeg',
      '/images/plantation2.jpeg', 
      '/images/plantation3.jpeg',
      '/images/plantation4.jpeg',
      '/images/plantation5.jpeg',
      '/images/plantation6.jpeg',
      '/images/plantation7.jpeg',
      '/images/plantation8.jpeg'
    ],
    'Immobilier': [
      '/images/maison.jpeg',
      '/images/plagenosybe.jpeg'
    ],
    'Transport & Logistique': [
      '/images/starex.jpeg',
      '/images/elevage1.jpeg',
      '/images/elevage2.jpeg',
      '/images/elevage3.jpeg',
      '/images/elevage4.jpeg'
    ],
    'Santé': [
      '/images/4x4.jpeg',
      '/images/elevage1.jpeg'
    ],
    'Événementiel': [
      '/images/tableChaise.jpeg',
      '/images/chaise1.jpeg',
      '/images/chaise2.jpeg'
    ]
  };

  const activityImages = allImages[activity.title] || [activity.image];

  const openLightbox = (img) => {
    setSelectedImage(img);
    setIsLightboxOpen(true);
  };

  const closeLightbox = () => {
    setSelectedImage(null);
    setIsLightboxOpen(false);
  };

  return (
    <>
      <div className="modal-overlay" onClick={onClose}>
        <div className="modal-content" onClick={(e) => e.stopPropagation()}>
          <div className="modal-header">
            <h3>{activity.title}</h3>
            <button className="modal-close" onClick={onClose}>×</button>
          </div>
          
          <div className="modal-body">
            <div className="modal-gallery">
              {activityImages.map((img, index) => (
                <div key={index} className="gallery-item" onClick={() => openLightbox(img)}>
                  <img src={img} alt={`${activity.title} ${index + 1}`} />
                  <div className="gallery-overlay">
                    <span className="zoom-icon">🔍</span>
                  </div>
                </div>
              ))}
            </div>
          
            <div className="modal-info">
              <div className="activity-details">
                <div className="activity-tag">{activity.tag}</div>
                <h4>{activity.title}</h4>
                <p>{activity.description}</p>
                
                {activity.services && (
                  <div className="activity-services">
                    <h5>Services proposés :</h5>
                    <div className="services-list">
                      {activity.services.map((service, index) => (
                        <span key={index} className="service-item">{service}</span>
                      ))}
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* LIGHTBOX */}
      {isLightboxOpen && selectedImage && (
        <div className="lightbox-overlay" onClick={closeLightbox}>
          <div className="lightbox-content" onClick={(e) => e.stopPropagation()}>
            <button className="lightbox-close" onClick={closeLightbox}>×</button>
            <img src={selectedImage} alt={`${activity.title} - Vue agrandie`} />
            <div className="lightbox-info">
              <h4>{activity.title}</h4>
              <p>Cliquez en dehors pour fermer</p>
            </div>
          </div>
        </div>
      )}
    </>
  );
};

export default ActivityModal;
