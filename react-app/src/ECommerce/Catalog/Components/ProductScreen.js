import React, { Component } from 'react';
import { Container, H2 } from 'native-base';
import { fetchProductDetail } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';
import {Image, ScrollView, StyleSheet, View, Text, WebView, Picker, Slider, Button, TouchableOpacity} from 'react-native'
import PropTypes from 'prop-types'
import Header from './../../../resources/components/Header'
import Carousel from 'react-native-snap-carousel';


const styles = StyleSheet.create({
    wrapper: {
        height: 300
    },
    slide: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center'
    },
})


class ProductScreen extends Component{

    constructor(props){
        super(props);
        this.state = {
            formdata: {}
        };
    }

    componentDidMount(){
        this.props.fetchProductDetail(this.props.navigation.getParam('id'));
    }

    addToCartPressed(){

    }

    render(){
        let images = [];
        _.each(this.props.product.images, (image) => {
            images.push({
                source: {uri: image.file_thumbnails.LARGE}
            })
        });

        return(
            <Container>
                <Header navigation={this.props.navigation} title="Product Screen"/>
                <ScrollView>
                    <H2>{this.props.product.title}</H2>
                    {this.props.product.images &&
                    <Carousel
                        ref={(c) => { this._carousel = c; }}
                        data={this.props.product.images}
                        renderItem={({item, index}) => {
                            return (
                                <View style={styles.slide}>
                                    <Image source={{uri:item.file_thumbnails.MEDIUM}} style={{width: 300, height: 300}}/>
                                    <Text style={styles.title}>{ item.file_thumbnails.MEDIUM }</Text>
                                </View>
                            );
                        }}
                        sliderWidth={300}
                        itemWidth={280}
                    />
                    }
                    <View style={{height: 300}}>
                        <WebView source={{html:this.props.product.description}}/>
                    </View>
                    <View>
                        <Text>Color</Text>
                        <Picker
                            selectedValue={this.state.formdata.language}
                            style={{ height: 50, width: 100 }}
                            onValueChange={(itemValue, itemIndex) => this.setState({'formdata': Object.assign({}, this.state.formdata, {language: itemValue})})}
                        >
                            <Picker.Item label="Java" value="java" />
                            <Picker.Item label="JavaScript" value="js" />
                        </Picker>

                    </View>
                    <View style={{flex: 1, flexDirection: 'row', alignItems:'center'}}>
                        <Text style={{width:80}}>Quantity</Text>
                        <Picker
                            selectedValue={this.state.formdata.quantity}
                            style={{ height: 50, width: 100}}
                            onValueChange={(itemValue, itemIndex) => this.setState({'formdata': Object.assign({}, this.state.formdata, {quantity: itemValue})})}
                        >
                            <Picker.Item label="1" value="1" />
                            <Picker.Item label="2" value="2" />
                        </Picker>
                    </View>
                    <View>
                        <Button onPress={this.addToCartPressed}
                                title="Add To Cart"
                        />
                        <TouchableOpacity>
                            <Text>Add to wishlist</Text>
                        </TouchableOpacity>
                    </View>
                </ScrollView>


            </Container>

        );
    }
}


function mapStateToProps(state, props){
    let id = props.navigation.getParam('id');
    let product = _.find(state.products,  (product) => {
        return parseInt(product.id) === parseInt(id);
    });
    return{
        product : product || {}
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({fetchProductDetail: fetchProductDetail}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(ProductScreen);
