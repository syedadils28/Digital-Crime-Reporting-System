const KARNATAKA_DISTRICTS = {
  "Bagalkot": ["Bagalkot", "Badami", "Bilagi", "Guledgudda", "Hunagund", "Ilkal", "Jamkhandi", "Mudhol", "Rabkavi Banhatti"],
  "Ballari": ["Ballari", "Kampli", "Kurugodu", "Sandur", "Siruguppa"],
  "Belagavi": ["Belagavi", "Athani", "Bailhongal", "Chikkodi", "Gokak", "Hukkeri", "Kagwad", "Khanapur", "Kittur", "Mudalagi", "Nippani", "Raibag", "Ramdurg", "Saundatti", "Yargatti"],
  "Bengaluru Rural": ["Devanahalli", "Doddaballapura", "Hosakote", "Nelamangala"],
  "Bengaluru Urban": ["Anekal", "Bengaluru East", "Bengaluru North", "Bengaluru South", "Bengaluru West", "Electronic City", "Indiranagar", "Jayanagar", "K.R. Puram", "Koramangala", "Malleswaram", "Shivajinagar", "Whitefield", "Yelahanka"],
  "Bidar": ["Bidar", "Aurad", "Basavakalyan", "Bhalki", "Chitgoppa", "Hulsoor", "Humnabad", "Kamalnagar"],
  "Chamarajanagar": ["Chamarajanagar", "Gundlupet", "Hanur", "Kollegal", "Yelandur"],
  "Chikkaballapura": ["Chikkaballapura", "Bagepalli", "Chelur", "Chintamani", "Gauribidanur", "Gudibande", "Manchenahalli", "Sidlaghatta"],
  "Chikkamagaluru": ["Chikkamagaluru", "Ajjampura", "Kadur", "Kalasa", "Koppa", "Mudigere", "Narasimharajapura", "Sringeri", "Tarikere"],
  "Chitradurga": ["Chitradurga", "Challakere", "Hiriyur", "Holalkere", "Hosadurga", "Molakalmuru"],
  "Dakshina Kannada": ["Mangaluru", "Bantwal", "Belthangady", "Kadaba", "Moodabidri", "Mulki", "Puttur", "Sullia", "Ullal"],
  "Davanagere": ["Davanagere", "Channagiri", "Harihara", "Honnali", "Jagalur", "Nyamathi"],
  "Dharwad": ["Dharwad", "Alnavar", "Annigeri", "Hubballi", "Kalghatgi", "Kundgol", "Navalgund"],
  "Gadag": ["Gadag", "Gajendragad", "Lakshmeshwar", "Mundargi", "Nargund", "Ron", "Shirahatti"],
  "Hassan": ["Hassan", "Alur", "Arkalgud", "Arsikere", "Belur", "Channarayapatna", "Holenarasipura", "Sakleshpur"],
  "Haveri": ["Haveri", "Byadgi", "Hanagal", "Hirekerur", "Ranebennur", "Rattihalli", "Savanur", "Shiggaon"],
  "Kalaburagi": ["Kalaburagi", "Afzalpur", "Aland", "Chincholi", "Chittapur", "Jewargi", "Kalagi", "Kamalapur", "Sedam", "Shahabad", "Yedrami"],
  "Kodagu": ["Madikeri", "Kushalnagar", "Ponnampet", "Somwarpet", "Virajpet"],
  "Kolar": ["Kolar", "Bangarapet", "K.G.F. (Robertsonpet)", "Malur", "Mulbagal", "Srinivaspur"],
  "Koppal": ["Koppal", "Gangavathi", "Kanakagiri", "Karatagi", "Kuknoor", "Kushtagi", "Yelburga"],
  "Mandya": ["Mandya", "Krishnarajapet", "Maddur", "Malavalli", "Nagamangala", "Pandavapura", "Srirangapatna"],
  "Mysuru": ["Mysuru", "Heggadadevankote", "Hunsur", "Krishnarajanagara", "Nanjangud", "Periyapatna", "Saligrama", "Saragur", "Tirumakudal Narsipur"],
  "Raichur": ["Raichur", "Devadurga", "Lingsugur", "Manvi", "Maski", "Sindhanur", "Sirwar"],
  "Ramanagara": ["Ramanagara", "Channapatna", "Harohalli", "Kanakapura", "Magadi"],
  "Shivamogga": ["Shivamogga", "Bhadravathi", "Hosanagara", "Sagar", "Shikaripura", "Soraba", "Thirthahalli"],
  "Tumakuru": ["Tumakuru", "Chikkanayakanahalli", "Gubbi", "Koratagere", "Kunigal", "Madhugiri", "Pavagada", "Sira", "Tiptur", "Turuvekere"],
  "Udupi": ["Udupi", "Brahmavar", "Byndoor", "Hebri", "Kapu", "Karkala", "Kundapura"],
  "Uttara Kannada": ["Karwar", "Ankola", "Bhatkal", "Dandeli", "Haliyal", "Honnavar", "Joida", "Kumta", "Mundgod", "Siddapur", "Sirsi", "Yellapur"],
  "Vijayapura": ["Vijayapura", "Alamela", "Babaleshwar", "Basavana Bagewadi", "Chadchan", "Devara Hippargi", "Indi", "Kolhar", "Muddebihal", "Nidagundi", "Sindagi", "Talikoti", "Tikota"],
  "Vijayanagara": ["Hosapete", "Hagaribommanahalli", "Harapanahalli", "Hoovina Hadagali", "Kotturu", "Kudligi"],
  "Yadgir": ["Yadgir", "Gurmitkal", "Hunasagi", "Shahapur", "Shorapur", "Wadagera"]
};

function populateCityOptions(districtVal, citySelect, selectedCity) {
  if (!citySelect) return;
  citySelect.innerHTML = '<option value="">-- Select City / Taluk --</option>';

  const list = KARNATAKA_DISTRICTS[districtVal] ? [...KARNATAKA_DISTRICTS[districtVal]] : [];
  if (selectedCity && !list.includes(selectedCity)) {
    list.unshift(selectedCity);
  }

  list.forEach(city => {
    const opt = document.createElement('option');
    opt.value = city;
    opt.textContent = city;
    if (selectedCity && city === selectedCity) {
      opt.selected = true;
    }
    citySelect.appendChild(opt);
  });
}

function initDistrictCity(districtId, cityId, initialDistrict, initialCity) {
  const distEl = document.getElementById(districtId);
  const cityEl = document.getElementById(cityId);
  if (!distEl || !cityEl) return;

  distEl.innerHTML = '<option value="">-- Select District --</option>';
  const districts = Object.keys(KARNATAKA_DISTRICTS);
  if (initialDistrict && !districts.includes(initialDistrict)) {
    districts.unshift(initialDistrict);
  }

  districts.forEach(d => {
    const opt = document.createElement('option');
    opt.value = d;
    opt.textContent = d;
    if (initialDistrict && d === initialDistrict) {
      opt.selected = true;
    }
    distEl.appendChild(opt);
  });

  populateCityOptions(distEl.value, cityEl, initialCity);

  distEl.addEventListener('change', () => {
    populateCityOptions(distEl.value, cityEl, '');
  });
}

function setDistrictCity(districtId, cityId, districtVal, cityVal) {
  const distEl = document.getElementById(districtId);
  const cityEl = document.getElementById(cityId);
  if (!distEl || !cityEl) return;

  if (districtVal && !Array.from(distEl.options).some(o => o.value === districtVal)) {
    const opt = document.createElement('option');
    opt.value = districtVal;
    opt.textContent = districtVal;
    distEl.appendChild(opt);
  }

  distEl.value = districtVal || '';
  populateCityOptions(distEl.value, cityEl, cityVal || '');
}
