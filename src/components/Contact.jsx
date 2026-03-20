import React, { useState } from 'react';

const Contact = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: ''
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);
  const [errors, setErrors] = useState({});

  const validateForm = () => {
    const newErrors = {};
    
    if (!formData.name.trim()) {
      newErrors.name = 'Le nom complet est requis';
    }
    
    if (!formData.email.trim()) {
      newErrors.email = 'L\'adresse email est requise';
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
      newErrors.email = 'L\'adresse email n\'est pas valide';
    }
    
    if (formData.phone && !/^[\+]?[1-9]\d{10,14}$/.test(formData.phone)) {
      newErrors.phone = 'Le numéro de téléphone n\'est pas valide';
    }
    
    if (!formData.subject) {
      newErrors.subject = 'Veuillez sélectionner un sujet';
    }
    
    if (!formData.message.trim()) {
      newErrors.message = 'Le message est requis';
    } else if (formData.message.trim().length < 10) {
      newErrors.message = 'Le message doit contenir au moins 10 caractères';
    }
    
    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
    // Clear error when user starts typing
    if (errors[name]) {
      setErrors(prev => ({
        ...prev,
        [name]: ''
      }));
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    
    if (!validateForm()) {
      return;
    }
    
    setIsSubmitting(true);
    
    // Simulate form submission
    setTimeout(() => {
      setIsSubmitting(false);
      setIsSuccess(true);
      setFormData({
        name: '',
        email: '',
        phone: '',
        subject: '',
        message: ''
      });
      setErrors({});
    }, 1400);
  };

  const contactInfo = [
    {
      icon: '📍',
      label: 'Localisation',
      value: 'Nosy Be, Madagascar'
    },
    {
      icon: '✉️',
      label: 'Email',
      value: 'contact@grace-sarl.mg'
    },
    {
      icon: '📞',
      label: 'Téléphone',
      value: '+261 XX XX XXX XX'
    },
    {
      icon: '🕐',
      label: 'Horaires',
      value: 'Lun – Ven : 8h00 – 17h00'
    }
  ];

  return (
    <section className="section" id="contact">
      <div className="container">
        <div className="activities-header">
          <div>
            <div className="label">Contact</div>
            <h2 className="section-title">Contactez-<em className="italic green">nous</em></h2>
            <p className="section-sub">
              Vous avez un projet ou des questions ? Notre équipe est disponible pour vous accompagner.
            </p>
          </div>
        </div>

        <div className="contact-grid">
          {/* Form */}
          <div>
            <form className="contact-form" onSubmit={handleSubmit}>
              <div className="form-row">
                <div className="form-group">
                  <label className="form-label">Nom complet *</label>
                  <input 
                    type="text" 
                    className={`form-input ${errors.name ? 'error' : ''}`}
                    placeholder="Jean Dupont" 
                    name="name"
                    value={formData.name}
                    onChange={handleInputChange}
                    required 
                  />
                  {errors.name && <span className="form-error">{errors.name}</span>}
                </div>
                <div className="form-group">
                  <label className="form-label">Adresse email *</label>
                  <input 
                    type="email" 
                    className={`form-input ${errors.email ? 'error' : ''}`}
                    placeholder="contact@example.com" 
                    name="email"
                    value={formData.email}
                    onChange={handleInputChange}
                    required 
                  />
                  {errors.email && <span className="form-error">{errors.email}</span>}
                </div>
              </div>
              <div className="form-group">
                <label className="form-label">Téléphone</label>
                <input 
                  type="tel" 
                  className={`form-input ${errors.phone ? 'error' : ''}`}
                  placeholder="+261 XX XX XXX XX" 
                  name="phone"
                  value={formData.phone}
                  onChange={handleInputChange}
                />
                {errors.phone && <span className="form-error">{errors.phone}</span>}
              </div>
              <div className="form-group">
                <label className="form-label">Nature de la demande *</label>
                <select 
                  className={`form-select form-input ${errors.subject ? 'error' : ''}`}
                  name="subject"
                  value={formData.subject}
                  onChange={handleInputChange}
                >
                  <option value="">Sélectionner un sujet…</option>
                  <option>Information générale</option>
                  <option>Investissement / Partenariat</option>
                  <option>Recrutement</option>
                  <option>Autre</option>
                </select>
                {errors.subject && <span className="form-error">{errors.subject}</span>}
              </div>
              <div className="form-group">
                <label className="form-label">Message *</label>
                <textarea 
                  className={`form-textarea ${errors.message ? 'error' : ''}`}
                  placeholder="Décrivez votre projet, commande ou demande…" 
                  name="message"
                  value={formData.message}
                  onChange={handleInputChange}
                  required
                ></textarea>
                {errors.message && <span className="form-error">{errors.message}</span>}
              </div>
              <button type="submit" className="form-submit" disabled={isSubmitting}>
                {isSubmitting ? (
                  <span style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem' }}>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" style={{ animation: 'spinSlow 0.8s linear infinite' }}>
                      <circle cx="12" cy="12" r="10"/>
                      <path d="M12 6v6l4 2"/>
                    </svg>
                    Envoi en cours…
                  </span>
                ) : (
                  'Envoyer ma demande →'
                )}
              </button>
              {isSuccess && (
                <div style={{
                  display: 'block',
                  textAlign: 'center',
                  padding: '1.5rem',
                  background: 'var(--green-glow)',
                  border: '1px solid var(--green-tropical)',
                  borderRadius: 'var(--radius-md)',
                  color: 'var(--green-tropical)',
                  fontSize: '0.95rem',
                  fontWeight: 600,
                  animation: 'scaleIn 0.4s cubic-bezier(0.23,1,0.32,1)'
                }}>
                  ✅ Message envoyé avec succès ! Nous vous répondrons dans les 48 heures ouvrables.
                </div>
              )}
            </form>
          </div>

          {/* Info + Map */}
          <div className="contact-info">
            <p className="contact-info-text">
              Basée à Nosy Be, Madagascar, Grace SARL est disponible pour tout projet de développement, investissement ou location de matériel.
            </p>
            {contactInfo.map((info, index) => (
              <div className="contact-item" key={index}>
                <div className="contact-item-icon">{info.icon}</div>
                <div>
                  <div className="contact-item-label">{info.label}</div>
                  <div className="contact-item-value">{info.value}</div>
                </div>
              </div>
            ))}
            <div className="contact-map">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60799.01234567!2d48.2634!3d-13.4167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDI1JzAwLjEiUyA0OMKwMTcnNDguMiJF!5e0!3m2!1sen!2smg!4v1234567890"
                allowFullScreen 
                loading="lazy" 
                title="Grace SARL — Nosy Be"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Contact;
