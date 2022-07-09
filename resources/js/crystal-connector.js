class CrystalConnector {

    setError(error) {

        switch (error.response.status) {
            case 401:
                window.location.href = crystalApi() + 'logout'
                break;
            case 403:
                window.location.href = crystalApi() + 'not-authorized/'
                break;
        }
    }

    async get(url) {
        let api = crystalApi() + url;
        if (url.split(crystalApi()).length > 1)
            api = url;
        try {
            let response = await axios.get(api)
            return response
        } catch (error) {
            this.setError(error);
            console.log(error)
            throw error
        }
    }

    async post(url, data) {
        let api = crystalApi() + url;
        if (url.split(crystalApi()).length > 1)
            api = url;
        try {
            let response = await axios.post(api, data)
            return response
        } catch (error) {
            if (error.response.data == "")
                this.setError(error);
            console.log(error)
            throw error
        }

    }

    async put(url, data) {
        let api = crystalApi() + url;
        if (url.split(crystalApi()).length > 1)
            api = url;
        try {
            let response = await axios.put(api, data)
            return response
        } catch (error) {
            if (error.response.data == "")
                this.setError(error);
            console.log(error)
            throw error
        }

    }

    async delete(url, data) {
        let api = crystalApi() + url;
        if (url.split(crystalApi()).length > 1)
            api = url;

        try {
            let response = await axios.delete(api, data)
            return response
        } catch (error) {
            if (error.response.data == "")
                this.setError(error);
            console.log(error)
            throw error
        }

    }

}
const CrystalConn = new CrystalConnector();