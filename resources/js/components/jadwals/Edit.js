import axios from 'axios';
import React, { useEffect, useState } from 'react';
import ReactDOM from 'react-dom';
import toast, { Toaster } from 'react-hot-toast';

function Edit(props) {
    //Fecthing data
    const [kelas, setKelas] = useState([])
    const [gurus, setGurus] = useState([])
    const [mapels, setMapels] = useState([])
    const [days, setDays] = useState([''])

    //untuk mendapatkan value dari inputan
    const [kelasId, setKelasId] = useState('')
    const [guruId, setGuruId] = useState('')
    const [mapelId, setMapelId] = useState('')
    const [hari, setHari] = useState('')
    const [jamMasuk, setJamMasuk] = useState('')
    const [jamKeluar, setJamKeluar] = useState('')

    //Notif ketika berhasil create jadwal
    const [errors, setErrors] = useState([''])

    const request = {
        kelas_id: kelasId,
        guru_id: guruId,
        mapel_id: mapelId,
        hari,
        jam_masuk:jamMasuk,
        jam_keluar:jamKeluar
    }

    const update = async (e) => {
        e.preventDefault();
        try {
            let response = await axios.put(props.endpoint, request)
            toast.success(response.data.message);
            setErrors([''])
        } catch (e) {
            setErrors(e.response.data.errors);
        }
    }

    const getKelas = async () => {
        try {
            let response = await axios.get('/kelas');
            setKelas(response.data)
        } catch (e) {
            console.log(e.message);
        }
    }

    const getGuruBySelectedKelas = async (e) => {
        setKelasId(e.target.value)
        let response = await axios.get(`/jadwals/get-guru-by-${e.target.value}`)
        setGurus(response.data);
    }

    const getMapelBySelectedGuru = async (e) => {
        setGuruId(e.target.value)
        let response = await axios.get(`/jadwals/get-mapel-by-${e.target.value}`)
        setMapels(response.data)
    }

    const getMapelId = (e) => {
        setMapelId(e.target.value)
    }

    const getJadwal = async () => {
        let jadwal = props.data
        let guru = await axios.get(`/jadwals/get-guru-by-${jadwal.kelas_id}`)
        let mapel = await axios.get(`/jadwals/get-mapel-by-${jadwal.guru_id}`)
        
        setKelasId(jadwal.kelas_id)
        setGurus(guru.data)
        setGuruId(jadwal.guru_id)
        setMapels(mapel.data)
        setMapelId(jadwal.mapel_id)
        setHari(jadwal.hari)
        setJamMasuk(jadwal.jam_masuk)
        setJamKeluar(jadwal.jam_keluar)
    }

    useEffect((e) => {
        setDays(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum\'at', 'Sabtu', 'Minggu'])
        getKelas()
        getJadwal()
    }, [])
    return (
        <div className="row">
            <div className="col-12 col-md-6 col-lg-6">
                <Toaster
                    position="bottom-center"
                    reverseOrder={true}
                />
                <div className="card">
                    <div className="card-header">
                        <h4>{props.title}</h4>
                    </div>
                    <div className="card-body">
                        <form onSubmit={update}>
                            <div className="form-group">
                                <label htmlFor="kelas">Kelas</label>
                                <select value={kelasId} onChange={getGuruBySelectedKelas} name="kelas" id="kelas" className="form-control">
                                    <option value={null}>Pilih Kelas</option>
                                    {
                                        kelas.map((k) => {
                                            return <option key={k.id} value={k.id}>{k.kd_kelas}</option>
                                        })
                                    }
                                </select>
                                {
                                    errors.kelas_id ?
                                        <div className="text-danger text-small">{errors.kelas_id}</div>
                                        : ''
                                }
                            </div>

                            {
                                gurus.length ?
                                    <div className="form-group">
                                        <label htmlFor="guru">Guru</label>
                                        <select value={guruId} onChange={getMapelBySelectedGuru} name="guru" id="guru" className="form-control">
                                            <option value={null}>Pilih Guru</option>
                                            {
                                                gurus.map((guru) => {
                                                    return <option key={guru.id} value={guru.id}>{guru.nama}</option>
                                                })
                                            }
                                        </select>
                                        {
                                            errors.guru_id ?
                                                <div className="text-danger text-small">{errors.guru_id}</div>
                                                : ''
                                        }
                                    </div>
                                    :
                                    ''
                            }

                            {
                                mapels.length ?
                                    <div className="form-group">
                                        <label htmlFor="mapel">Matapelajaran</label>
                                        <select value={mapelId} onChange={getMapelId} name="mapel" id="mapel" className="form-control">
                                            <option value={null}>Pilih Matapelajaran</option>
                                            {
                                                mapels.map((mapel) => {
                                                    return <option key={mapel.id} value={mapel.id}>{mapel.nm_mapel}</option>
                                                })
                                            }
                                        </select>
                                        {
                                            errors.mapel_id ?
                                                <div className="text-danger text-small">{errors.mapel_id}</div>
                                                : ''
                                        }
                                    </div>
                                    :
                                    ''
                            }

                            <div className="form-group">
                                <label htmlFor="hari">Hari</label>
                                <select value={hari} onChange={e => setHari(e.target.value)} type="text" className="form-control" name="hari" id="hari" >
                                    <option value={null}>Pilih Hari</option>
                                    {
                                        days.map((day) => {
                                            return <option key={day} value={day}>{day}</option>
                                        })
                                    }
                                </select>
                                {
                                    errors.hari ?
                                        <div className="text-danger text-small">{errors.hari}</div>
                                        : ''
                                }
                            </div>

                            <div className="row">
                                <div className="col">
                                    <div className="form-group">
                                        <label htmlFor="jam_masuk">Jam Masuk</label>
                                        <input value={jamMasuk} onChange={e => setJamMasuk(e.target.value)} type="time" className="form-control timepicker" name="jam_masuk" id="jam_masuk" />
                                        {
                                            errors.jam_masuk ?
                                                <div className="text-danger text-small">{errors.jam_masuk}</div>
                                                : ''
                                        }
                                    </div>
                                </div>

                                <div className="col">
                                    <div className="form-group">
                                        <label htmlFor="jam_keluar">Jam Keluar</label>
                                        <input value={jamKeluar} onChange={e => setJamKeluar(e.target.value)} type="time" className="form-control timepicker" name="jam_keluar" id="jam_keluar" />
                                        {
                                            errors.jam_keluar ?
                                                <div className="text-danger text-small">{errors.jam_keluar}</div>
                                                : ''
                                        }
                                    </div>
                                </div>
                            </div>

                            <div className="form-group d-flex justify-content-between">
                                <button type="submit" className="btn btn-dark btn-lg">
                                    Update
                                </button>
                                <a href="/jadwals" className="btn btn-light btn-lg">
                                    Back
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    );
}
export default Edit

if (document.getElementById('edit-jadwal')) {
    var item = document.getElementById('edit-jadwal');
    ReactDOM.render(
        <Edit
            endpoint={item.getAttribute('endpoint')}
            data={JSON.parse(item.getAttribute('data'))}
            title={item.getAttribute('title')}
        />, item);
}