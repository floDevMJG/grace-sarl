import React, { useState } from 'react';

const ContactNew = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
    type: 'general'
  });

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    console.log('Formulaire soumis:', formData);
    // Ici vous pouvez ajouter la logique d'envoi
  };

  const contactInfo = [
    {
      icon: '📍',
      title: 'Adresse',
      content: 'Nosy Be, Madagascar'
    },
    {
      icon: '📧',
      title: 'Email',
      content: 'contact@gracesarl.mg'
    },
    {
      icon: '📞',
      title: 'Téléphone',
      content: '+261 340 00 00 00'
    },
    {
      icon: '⏰',
      title: 'Horaires',
      content: 'Lun-Ven: 8h-18h'
    }
  ];

  return (
    <section className="contact-new" id="contact">
      <div className="container">
        <div className="section-header">
          <div className="section-label">Contact rapide</div>
          <h2 className="section-title">Entrons en <span className="highlight">contact</span></h2>
          <p className="section-sub">
            Notre équipe est à votre disposition pour tous vos projets
          </p>
        </div>

        <div className="contact-grid">
          <div className="contact-form-section">
            <div className="form-header">
              <h3>Envoyez-nous un message</h3>
              <p>
                Pour toute demande d'information, de partenariat ou d'investissement
              </p>
            </div>

            <form className="contact-form" onSubmit={handleSubmit}>
              <div className="form-row">
                <div className="form-group">
                  <label htmlFor="name">Nom complet *</label>
                  <input
                    type="text"
                    id="name"
                    name="name"
                    value={formData.name}
                    onChange={handleChange}
                    required
                  />
                </div>
                <div className="form-group">
                  <label htmlFor="email">Email *</label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    value={formData.email}
                    onChange={handleChange}
                    required
                  />
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label htmlFor="phone">Téléphone</label>
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value={formData.phone}
                    onChange={handleChange}
                  />
                </div>
                <div className="form-group">
                  <label htmlFor="type">Type de demande</label>
                  <select id="type" name="type" value={formData.type} onChange={handleChange}>
                    <option value="general">Information générale</option>
                    <option value="investissement">Investissement</option>
                    <option value="partenariat">Partenariat</option>
                    <option value="emploi">Emploi</option>
                  </select>
                </div>
              </div>

              <div className="form-group">
                <label htmlFor="subject">Sujet *</label>
                <input
                  type="text"
                  id="subject"
                  name="subject"
                  value={formData.subject}
                  onChange={handleChange}
                  required
                />
              </div>

              <div className="form-group">
                <label htmlFor="message">Message *</label>
                <textarea
                  id="message"
                  name="message"
                  value={formData.message}
                  onChange={handleChange}
                  rows="6"
                  required
                ></textarea>
              </div>

              <button type="submit" className="btn-primary">
                Envoyer le message
              </button>
            </form>
          </div>

          <div className="contact-info-section">
            <div className="info-card">
              <h3>Informations de contact</h3>
              <div className="contact-items">
                {contactInfo.map((info, index) => (
                  <div className="contact-item" key={index}>
                    <div className="contact-icon">{info.icon}</div>
                    <div className="contact-details">
                      <div className="contact-title">{info.title}</div>
                      <div className="contact-content">{info.content}</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>

            <div className="info-card">
              <h3>Siège social</h3>
              <div className="map-container">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6036.698!2d48.2634!3d-13.4167!2m3!1f0!2m0!2f0!2m3!2m2!2f0!3m1!2s0x670c8c9"
                  width="100%"
                  height="300"
                  style={{ border: 0 }}
                  allowFullScreen=""
                  loading="lazy"
                  title="Grace SARL - Nosy Be"
                ></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default ContactNew;
